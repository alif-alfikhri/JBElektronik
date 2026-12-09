<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $myId = Auth::id();

        $messages = Message::with(['sender', 'receiver', 'product'])
            ->where(function ($q) use ($myId) {
                $q->where('sender_id',$myId)
                  ->orWhere('receiver_id', $myId);
            })
            ->orderByDesc('created_at')
            ->get();

        $conversations =$messages->groupBy(function ($msg) use ($myId) {
            return $msg->sender_id ===$myId ? $msg->receiver_id :$msg->sender_id;
        })->map(function ($thread) use ($myId) {$latestMessage = $thread->first();$partner = $latestMessage->sender_id ===$myId
                ? $latestMessage->receiver
                : $latestMessage->sender;

            if (!$partner) {
                return null;
            }

            $unreadCount = $thread->where('sender_id',$partner->id)
                ->where('receiver_id', $myId)
                ->whereNull('read_at')
                ->count();

            return [
                'partner' => $partner,
                'latest_message' => $latestMessage,
                'unread_count' => $unreadCount,
            ];
        })->filter()->values();

        return view('mahasiswa.chat.index', compact('conversations'));
    }

    public function show(Request $request, User$user)
    {
        $myId = Auth::id();

        if ($user->id ===$myId) {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Anda tidak dapat mengirim pesan ke akun sendiri.');
        }

        $product = null;
        if ($request->filled('product_id')) {
            $product = Product::with('category')->find($request->product_id);
        }

        // Tandai pesan masuk dari lawan bicara sebagai sudah dibaca
        Message::where('sender_id', $user->id)
            ->where('receiver_id', $myId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = Message::with('product')
            ->where(function ($q) use ($myId, $user) {$q->where('sender_id', $myId)->where('receiver_id',$user->id);
            })
            ->orWhere(function ($q) use ($myId, $user) {$q->where('sender_id', $user->id)->where('receiver_id',$myId);
            })
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('mahasiswa.chat.show', compact('user', 'messages', 'product'));
    }

    public function store(Request $request, User$user)
    {
        $request->validate([
            'body' => 'nullable|string|max:2000',
            'product_id' => 'nullable|exists:products,id',
        ]);

        if ($user->id === Auth::id()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Anda tidak dapat mengirim pesan ke akun sendiri.'], 422);
            }
            return back()->with('error', 'Anda tidak dapat mengirim pesan ke akun sendiri.');
        }

        $isTargetAdmin = ($user->role ?? '') === 'admin'
            || (method_exists($user, 'isAdmin') &&$user->isAdmin());

        if ($isTargetAdmin) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Pesan dari admin tidak dapat dibalas.'], 403);
            }
            return back()->with('error', 'Pesan dari admin tidak dapat dibalas.');
        }

        if (!$request->filled('body') && !$request->filled('product_id')) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Pesan tidak boleh kosong.'], 422);
            }
            return back()->with('error', 'Pesan tidak boleh kosong.');
        }

        $body =$request->body;
        if ($request->filled('product_id') && blank($body)) {$product = Product::find($request->product_id);$body = 'Halo kak, apakah barang "' . ($product->nama_barang ?? 'ini') . '" masih tersedia?';
        }

        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $user->id,
            'product_id' => $request->product_id,
            'body' => $body,
        ]);

        if ($request->expectsJson()) {$message->load('product');
            return response()->json([
                'ok' => true,
                'message' => $this->formatMessagePayload($message, (int) Auth::id()),
            ], 201);
        }

        return redirect()->route('mahasiswa.chat.show', $user->id);
    }

    public function pollInbox()
    {
        $myId = (int) Auth::id();

        $unreadTotal = Message::where('receiver_id',$myId)
            ->whereNull('read_at')
            ->count();

        $messages = Message::with(['sender', 'receiver', 'product'])
            ->where(function ($q) use ($myId) {
                $q->where('sender_id',$myId)
                  ->orWhere('receiver_id', $myId);
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $conversations =$messages->groupBy(function ($msg) use ($myId) {
            return $msg->sender_id ===$myId ? $msg->receiver_id :$msg->sender_id;
        })->map(function ($thread) use ($myId) {$latestMessage = $thread->first();$partner = $latestMessage->sender_id ===$myId
                ? $latestMessage->receiver
                : $latestMessage->sender;

            if (!$partner) {
                return null;
            }

            $unreadCount = $thread->where('sender_id',$partner->id)
                ->where('receiver_id', $myId)
                ->whereNull('read_at')
                ->count();

            $isAdminPartner = ($partner->role ?? '') === 'admin'
                || (method_exists($partner, 'isAdmin') &&$partner->isAdmin())
                || ($latestMessage->is_from_admin ?? false);

            $displayName =$isAdminPartner ? 'ADMIN JUALIN' : $partner->name;
            $avatar =$isAdminPartner
                ? asset('images/logosaja.png')
                : (!empty($partner->avatar) ? asset('storage/' . $partner->avatar) : null);

            $ts =$latestMessage->created_at;
            $timeLabel =$ts->isToday()
                ? $ts->format('H:i')
                : ($ts->isYesterday() ? 'Kemarin' :$ts->format('d/m/y'));

            $preview = $latestMessage->body ?: ($latestMessage->product ? 'Produk dilampirkan' : '');

            return [
                'partner_id'   => $partner->id,
                'display_name' => $displayName,
                'initial'      => $isAdminPartner ? 'A' : mb_strtoupper(mb_substr(trim((string) ($partner->name ?? 'M')), 0, 1)),
                'avatar'       => $avatar,
                'is_admin'     => $isAdminPartner,
                'url'          => route('mahasiswa.chat.show', $partner->id),
                'product_name' => $latestMessage->product->nama_barang ?? null,
                'preview'      => $preview,
                'is_mine'      => $latestMessage->sender_id ===$myId,
                'time_label'   => $timeLabel,
                'unread_count' => $unreadCount,
                'search_blob'  => mb_strtolower($displayName . ' ' . ($latestMessage->product->nama_barang ?? '') . ' ' . $preview),
            ];
        })->filter()->values();

        return response()->json([
            'unread_total'  => $unreadTotal,
            'conversations' => $conversations,
        ]);
    }

    public function pollMessages(Request $request, User$user)
    {
        $myId = (int) Auth::id();

        if ($user->id ===$myId) {
            return response()->json(['messages' => []]);
        }

        if ($request->boolean('mark_read', true)) {
            Message::where('sender_id', $user->id)
                ->where('receiver_id', $myId)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        $messages = Message::with('product')
            ->where(function ($q) use ($myId, $user) {$q->where('sender_id', $myId)->where('receiver_id',$user->id);
            })
            ->orWhere(function ($q) use ($myId, $user) {$q->where('sender_id', $user->id)->where('receiver_id',$myId);
            })
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return response()->json([
            'messages' => $messages->map(fn ($m) => $this->formatMessagePayload($m,$myId))->values(),
        ]);
    }

    private function formatMessagePayload(Message $msg, int$myId): array
    {
        $bulanIndo = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $dt = $msg->created_at ? Carbon::parse($msg->created_at) : now();
        if ($dt->isToday()) {$dateLabel = 'Hari ini';
        } elseif ($dt->isYesterday()) {$dateLabel = 'Kemarin';
        } else {
            $dateLabel =$dt->day . ' ' . ($bulanIndo[$dt->month] ?? $dt->format('M')) . ' ' .$dt->year;
        }

        $productData = null;
        if ($msg->product) {$photo = null;
            if ($msg->product->relationLoaded('photos') &&$msg->product->photos->isNotEmpty()) {
                $photo = asset('storage/' .$msg->product->photos->first()->path);
            } elseif (!empty($msg->product->foto)) {
                $photo = asset('storage/' .$msg->product->foto);
            }

            $productData = [
                'id'              => $msg->product->id,
                'nama_barang'     => $msg->product->nama_barang,
                'harga_formatted' => isset($msg->product->harga)
                    ? 'Rp ' . number_format($msg->product->harga, 0, ',', '.')
                    : null,
                'photo'           => $photo,
                'url'             => route('mahasiswa.toko.show', $msg->product->id),
            ];
        }

        return [
            'id'         => $msg->id,
            'is_me'      => $msg->sender_id ===$myId,
            'body'       => $msg->body,
            'is_read'    => !empty($msg->read_at),
            'time'       => $dt->format('H:i'),
            'date_key'   => $dt->format('Y-m-d'),
            'date_label' => $dateLabel,
            'product'    => $productData,
        ];
    }
}
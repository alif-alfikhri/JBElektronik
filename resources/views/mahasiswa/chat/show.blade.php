@php
    $isAdminPartner = ($user->role ?? '') === 'admin' || (method_exists($user, 'isAdmin') && $user->isAdmin());
    $displayPartnerName = $isAdminPartner ? 'ADMIN JUALIN' : $user->name;
    $adminFixedPhoto = asset('images/admin-jualin.png');
    $partnerAvatar = $isAdminPartner
        ? $adminFixedPhoto
        : (!empty($user->avatar) ? asset('storage/' . $user->avatar) : null);
    $partnerInitial = $isAdminPartner
        ? 'A'
        : mb_strtoupper(mb_substr(trim((string) ($user->name ?? 'M')), 0, 1));

    $canReport = !$isAdminPartner && auth()->id() !== $user->id;
    $chatProduct = $product ?? $messages->pluck('product')->filter()->last();

    $productReasons = [
        'Barang tidak sesuai deskripsi atau foto',
        'Harga tidak wajar atau terindikasi penipuan',
        'Barang sudah terjual namun belum diperbarui',
        'Barang terlarang atau melanggar aturan kampus',
        'Lainnya',
    ];
    $userReasons = [
        'Penjual tidak responsif atau mempersulit transaksi',
        'Terindikasi penipuan atau perilaku tidak jujur',
        'Menggunakan bahasa tidak sopan atau spam',
        'Informasi lokasi atau metode COD tidak sesuai',
        'Lainnya',
    ];

    $groupedMessages = $messages->groupBy(function ($msg) {
        return optional($msg->created_at)->format('Y-m-d') ?? 'tanpa-tanggal';
    });

    $todayKey = now()->format('Y-m-d');
    $yesterdayKey = now()->subDay()->format('Y-m-d');
    $bulanIndo = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    $resolveProductPhoto = function ($prod) {
        if (!$prod) {
            return null;
        }
        if ($prod->relationLoaded('photos') && $prod->photos->isNotEmpty()) {
            return asset('storage/' . $prod->photos->first()->path);
        }
        if (!empty($prod->foto)) {
            return asset('storage/' . $prod->foto);
        }
        return null;
    };

    $quickReplies = [
        'Apakah barang ini masih tersedia?',
        'Bisa COD di area kampus?',
        'Boleh nego harganya?',
        'Bagaimana kondisi barangnya?',
    ];
@endphp

@extends('layouts.app')

@section('title', 'Chat dengan ' . $displayPartnerName . ' - Jualin PCR')

@push('styles')
    <style>
        @keyframes bubbleIn { from { opacity: 0; transform: translateY(8px) scale(.98); } to { opacity: 1; transform: none; } }
        .bubble-in { animation: bubbleIn .3s cubic-bezier(.22, 1, .36, 1) both; }

        @keyframes sendWiggle {
            0%, 100% { transform: rotate(0deg) scale(1); }
            20%      { transform: rotate(-14deg) scale(1.08); }
            40%      { transform: rotate(12deg) scale(1.08); }
            60%      { transform: rotate(-9deg) scale(1.04); }
            80%      { transform: rotate(7deg) scale(1.04); }
        }
        #chat-send:hover:not(:disabled) .send-wiggle {
            animation: sendWiggle .55s cubic-bezier(.36, .07, .19, .97) both;
        }

        .btn-shine { position: relative; overflow: hidden; }
        .btn-shine::after {
            content: ""; position: absolute; inset: 0; pointer-events: none;
            background: linear-gradient(110deg, transparent 40%, rgba(255,255,255,.3) 50%, transparent 60%);
            transform: translateX(-110%); transition: transform .9s cubic-bezier(.22,1,.36,1);
        }
        .btn-shine:hover::after { transform: translateX(110%); }

        #reportModal.open #reportBox { opacity: 1; transform: none; }

        #chat-messages-container { scroll-behavior: smooth; }
        #chat-messages-container::-webkit-scrollbar { width: 5px; }
        #chat-messages-container::-webkit-scrollbar-track { background: transparent; }
        #chat-messages-container::-webkit-scrollbar-thumb { background: #fdba74; border-radius: 9999px; }
        #chat-messages-container::-webkit-scrollbar-button { display: none !important; width: 0 !important; height: 0 !important; }

        /* Matikan total scrollbar bawaan di kolom input pesan */
        #chat-body {
            scrollbar-width: none !important;
            -ms-overflow-style: none !important;
        }
        #chat-body::-webkit-scrollbar,
        #chat-body::-webkit-scrollbar-button,
        #chat-body::-webkit-scrollbar-track,
        #chat-body::-webkit-scrollbar-thumb {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
            background: transparent !important;
        }

        .reply-quote-box {
            display: block;
            max-width: 190px;
            padding: 3px 7px;
            margin-bottom: 4px;
            border-radius: 7px;
            border-left-width: 2.5px;
            border-left-style: solid;
            font-size: 10.5px;
            line-height: 1.25;
        }

        .reply-quote-clamp {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            word-break: break-word;
            margin-top: 1px;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
    </style>
@endpush

@section('content')
<div class="max-w-3xl mx-auto h-[min(760px,calc(100vh-170px))] min-h-[500px] bg-white rounded-[2rem] ring-1 ring-orange-100 shadow-xl shadow-orange-200/40 overflow-hidden flex flex-col">

    <!-- Header chat -->
    <div class="relative px-4 sm:px-5 py-3.5 bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white flex items-center gap-3 shrink-0 overflow-hidden">
        <div class="pointer-events-none absolute -right-10 -top-16 w-44 h-44 rounded-full bg-amber-200/40 blur-3xl"></div>

        <a href="{{ route('mahasiswa.chat.index') }}" aria-label="Kembali ke daftar pesan" title="Kembali"
           class="relative w-10 h-10 shrink-0 rounded-full bg-white/15 hover:bg-white/25 ring-1 ring-white/30 flex items-center justify-center transition-all hover:-translate-x-0.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
        </a>

        <div class="relative w-11 h-11 rounded-full bg-white/20 text-white font-bold flex items-center justify-center shrink-0 overflow-hidden ring-2 ring-white/70 shadow-md">
            @if($partnerAvatar)
                <img src="{{ $partnerAvatar }}" alt="{{ $displayPartnerName }}" class="w-full h-full object-cover">
            @else
                <span class="select-none">{{ $partnerInitial }}</span>
            @endif
        </div>

        <div class="relative min-w-0 flex-1">
            <div class="flex items-center gap-1.5">
                <h2 class="font-display text-base font-bold truncate {{ $isAdminPartner ? 'tracking-wide' : '' }}">{{ $displayPartnerName }}</h2>
                @if($isAdminPartner)
                    <span title="Akun Resmi Admin Jualin" aria-label="Akun Resmi Admin Jualin" class="inline-flex items-center justify-center shrink-0 text-white">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 1.5l2.35 1.97 3.05-.37.75 2.98 2.86 1.15-.78 2.97 1.77 2.5-2.18 2.15.27 3.06-3.03.52-1.52 2.68L12 22.5l-2.35-1.97-3.05.37-.75-2.98-2.86-1.15.78-2.97-1.77-2.5 2.18-2.15-.27-3.06 3.03-.52L8.75 2l3.25-.5zm4.03 8.22a.75.75 0 00-1.06-1.06l-4.22 4.22-1.72-1.72a.75.75 0 00-1.06 1.06l2.25 2.25c.3.29.77.29 1.06 0l4.75-4.75z" />
                        </svg>
                    </span>
                @endif
            </div>
            <p class="text-xs text-orange-50/95">{{ $isAdminPartner ? 'Admin Resmi • Jualin PCR' : 'Mahasiswa • Jualin PCR' }}</p>
        </div>

        @if($canReport)
            <button type="button" onclick="openReportModal()"
                title="Laporkan pengguna atau barang"
                aria-label="Laporkan pengguna atau barang"
                class="relative w-10 h-10 shrink-0 rounded-full bg-white/15 hover:bg-red-500/85 ring-1 ring-white/30 hover:ring-red-200 text-white flex items-center justify-center transition-all cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
                </svg>
            </button>
        @endif
    </div>

    @if(session('success'))
        <div data-autodismiss class="shrink-0 flex items-center gap-2.5 px-4 py-2.5 bg-emerald-50 border-b border-emerald-200 text-emerald-800 text-xs sm:text-sm font-medium transition-all duration-300">
            <svg class="w-4 h-4 shrink-0 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span class="flex-1">{{ session('success') }}</span>
            <button type="button" data-dismiss class="text-emerald-500 hover:text-emerald-700 cursor-pointer font-bold" aria-label="Tutup">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div data-autodismiss class="shrink-0 flex items-center gap-2.5 px-4 py-2.5 bg-red-50 border-b border-red-200 text-red-700 text-xs sm:text-sm font-medium transition-all duration-300">
            <svg class="w-4 h-4 shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/></svg>
            <span class="flex-1">{{ $errors->first() }}</span>
            <button type="button" data-dismiss class="text-red-500 hover:text-red-700 cursor-pointer font-bold" aria-label="Tutup">&times;</button>
        </div>
    @endif

    <!-- Riwayat pesan -->
    <div class="relative flex-1 min-h-0">
        <div id="chat-messages-container" class="h-full p-4 sm:p-6 space-y-5 overflow-y-auto bg-gradient-to-b from-orange-50/50 via-amber-50/20 to-orange-50/40">
            @forelse($groupedMessages as $dateKey => $dayMessages)
                @php
                    if ($dateKey === $todayKey) {
                        $dateLabel = 'Hari ini';
                    } elseif ($dateKey === $yesterdayKey) {
                        $dateLabel = 'Kemarin';
                    } elseif ($dateKey !== 'tanpa-tanggal') {
                        $dt = \Carbon\Carbon::createFromFormat('Y-m-d', $dateKey);
                        $dateLabel = $dt->day . ' ' . ($bulanIndo[$dt->month] ?? $dt->format('M')) . ' ' . $dt->year;
                    } else {
                        $dateLabel = '';
                    }
                @endphp

                <div class="space-y-3">
                    @if($dateLabel !== '')
                        <div class="sticky top-0 z-10 flex justify-center my-1">
                            <span class="px-3.5 py-1 rounded-full bg-white/90 backdrop-blur ring-1 ring-orange-200/80 shadow-sm text-[11px] font-semibold text-stone-600">{{ $dateLabel }}</span>
                        </div>
                    @endif

                    @foreach($dayMessages as $msg)
                        @php
                            $isMe = $msg->sender_id === auth()->id();
                            $isRead = !empty($msg->read_at);
                            $isDeleted = !empty($msg->deleted_at);
                            $msgProductPhoto = !$isDeleted ? $resolveProductPhoto($msg->product) : null;
                            $replyAuthor = $isMe ? 'Anda' : $displayPartnerName;
                            $replySnippet = $msg->body ?: ($msg->product->nama_barang ?? 'Produk dilampirkan');
                            $hasMenu = !$isDeleted && (!$isAdminPartner || $isMe);
                        @endphp
                        <div class="bubble-in flex {{ $isMe ? 'justify-end' : 'justify-start' }}" data-msg-id="{{ $msg->id }}" style="animation-delay: {{ min($loop->index, 8) * 20 }}ms">
                            <div class="group/msg relative max-w-[85%] sm:max-w-md space-y-1 {{ $isMe ? 'items-end' : 'items-start' }} flex flex-col">

                                @if(!$isDeleted && $msg->product)
                                    <a href="{{ route('mahasiswa.toko.show', $msg->product->id) }}"
                                       class="group w-full p-3 rounded-2xl bg-white ring-1 ring-orange-200 hover:ring-orange-400 hover:shadow-md transition-all flex items-center gap-3">
                                        @if($msgProductPhoto)
                                            <img src="{{ $msgProductPhoto }}" alt="{{ $msg->product->nama_barang }}" class="w-14 h-14 rounded-xl object-cover bg-orange-50 shrink-0 transition-transform duration-300 group-hover:scale-105">
                                        @endif
                                        <div class="min-w-0">
                                            <p class="text-[11px] font-bold text-orange-600">Produk ditanyakan</p>
                                            <p class="text-sm font-semibold text-stone-900 truncate">{{ $msg->product->nama_barang }}</p>
                                            @if(isset($msg->product->harga))
                                                <p class="font-display text-sm font-extrabold text-orange-600">Rp {{ number_format($msg->product->harga, 0, ',', '.') }}</p>
                                            @endif
                                        </div>
                                    </a>
                                @endif

                                @if($isDeleted)
                                    <div class="px-3.5 py-2 rounded-2xl text-xs sm:text-sm italic {{ $isMe ? 'bg-orange-50/90 text-orange-700/80 ring-1 ring-orange-200/80 rounded-br-md' : 'bg-stone-100/90 text-stone-500 ring-1 ring-stone-200/80 rounded-bl-md' }}">
                                        Pesan telah dihapus
                                    </div>
                                @elseif($msg->body)
                                    <div class="relative inline-flex flex-col max-w-full px-3.5 py-2 {{ $hasMenu ? 'pr-7' : '' }} rounded-2xl text-sm leading-relaxed break-words whitespace-pre-line {{ $isMe ? 'bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white rounded-br-md shadow-md shadow-orange-300/40' : 'bg-white ring-1 ring-orange-100 text-stone-800 rounded-bl-md shadow-sm' }}">
                                        @if($msg->replyTo)
                                            @php
                                                $rSender = $msg->replyTo->sender;
                                                $rIsAdmin = ($rSender?->role ?? '') === 'admin' || ($rSender && method_exists($rSender, 'isAdmin') && $rSender->isAdmin());
                                                $rIsSelf = (int) $msg->replyTo->sender_id === (int) auth()->id();
                                                $rAuthor = $rIsSelf ? 'Anda' : ($rIsAdmin ? 'ADMIN JUALIN' : ($rSender?->name ?? 'Pengguna'));
                                                $rText = !empty($msg->replyTo->deleted_at) ? 'Pesan telah dihapus' : ($msg->replyTo->body ?: ($msg->replyTo->product->nama_barang ?? 'Produk dilampirkan'));

                                                if ($isMe) {
                                                    $quoteBoxStyle = 'background: rgba(124, 45, 18, 0.22); border-left-color: ' . ($rIsSelf ? '#fde047' : '#fed7aa') . '; color: rgba(255,255,255,0.95);';
                                                    $quoteAuthorStyle = $rIsSelf ? 'color: #fef08a;' : 'color: #ffedd5;';
                                                } else {
                                                    $quoteBoxStyle = 'background: #fff7ed; border-left-color: ' . ($rIsSelf ? '#ea580c' : '#c026d3') . '; color: #44403c;';
                                                    $quoteAuthorStyle = $rIsSelf ? 'color: #c2410c;' : 'color: #a21caf;';
                                                }
                                            @endphp
                                            <div class="reply-quote-box" style="{{ $quoteBoxStyle }}">
                                                <p class="font-bold text-[10px] leading-none truncate" style="{{ $quoteAuthorStyle }}">{{ $rAuthor }}</p>
                                                <p class="reply-quote-clamp {{ !empty($msg->replyTo->deleted_at) ? 'italic opacity-80' : '' }}">{{ $rText }}</p>
                                            </div>
                                        @endif

                                        <span>{{ $msg->body }}</span>

                                        @if($hasMenu)
                                            <button type="button" aria-label="Opsi pesan"
                                                class="msg-menu-trigger opacity-0 group-hover/msg:opacity-100 focus:opacity-100 absolute top-1.5 right-1.5 w-5 h-5 rounded-full flex items-center justify-center transition-opacity cursor-pointer {{ $isMe ? 'text-white/85 hover:text-white hover:bg-black/15' : 'text-stone-400 hover:text-stone-700 hover:bg-stone-100' }}">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                                            </button>

                                            <div class="msg-action-menu hidden absolute top-6 {{ $isMe ? 'right-0' : 'left-0' }} z-30 min-w-[96px] rounded-xl bg-white/95 backdrop-blur-md border border-orange-200/80 shadow-md shadow-orange-950/10 divide-y divide-orange-100/90 text-[11px] leading-none text-stone-700 overflow-hidden">
                                                @if(!$isAdminPartner)
                                                    <button type="button"
                                                        data-reply-id="{{ $msg->id }}"
                                                        data-reply-author="{{ $replyAuthor }}"
                                                        data-reply-text="{{ \Illuminate\Support\Str::limit($replySnippet, 90) }}"
                                                        class="reply-msg-btn w-full px-2.5 py-2 text-left font-semibold text-stone-700 hover:bg-orange-50 hover:text-orange-600 flex items-center gap-1.5 whitespace-nowrap transition-colors cursor-pointer">
                                                        <svg class="w-3 h-3 shrink-0 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                                        <span>Reply</span>
                                                    </button>
                                                @endif
                                                @if($isMe)
                                                    <button type="button"
                                                        data-delete-msg-url="{{ route('mahasiswa.chat.destroy', $msg->id) }}"
                                                        class="delete-msg-btn w-full px-2.5 py-2 text-left font-semibold text-red-600 hover:bg-red-50 flex items-center gap-1.5 whitespace-nowrap transition-colors cursor-pointer">
                                                        <svg class="w-3 h-3 shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        <span>Delete</span>
                                                    </button>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                <div class="flex items-center gap-1 text-[10px] text-stone-400 px-1">
                                    <span>{{ optional($msg->created_at)->format('H:i') }}</span>
                                    @if($isMe)
                                        <svg class="w-3.5 h-3.5 {{ $isRead ? 'text-orange-500' : 'text-stone-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            @if($isRead)
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2 13l4 4L16 7M10 15l2 2L22 7"/>
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                            @endif
                                        </svg>
                                        <span class="{{ $isRead ? 'text-orange-600 font-semibold' : '' }}">{{ $isRead ? 'Dibaca' : 'Terkirim' }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @empty
                <div class="h-full flex flex-col items-center justify-center text-center">
                    <div class="w-16 h-16 rounded-3xl bg-orange-100 text-orange-500 flex items-center justify-center -rotate-3">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    </div>
                    <p class="text-sm text-stone-500 mt-3">Mulai percakapan dengan <span class="font-semibold text-stone-700">{{ $displayPartnerName }}</span>.</p>
                </div>
            @endforelse
        </div>

        <!-- Tombol ke pesan terbaru -->
        <button type="button" id="scroll-bottom-btn" aria-label="Ke pesan terbaru"
            class="absolute bottom-3 right-4 w-10 h-10 rounded-full bg-white text-orange-600 ring-1 ring-orange-200 shadow-lg flex items-center justify-center opacity-0 translate-y-2 pointer-events-none transition-all duration-300 hover:bg-orange-50 cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
        </button>
    </div>

    <!-- Lampiran produk otomatis -->
    @if($product)
        @php $attachedProductPhoto = $resolveProductPhoto($product); @endphp
        <div id="attached-product" class="px-4 sm:px-6 py-3 bg-gradient-to-r from-orange-50 via-amber-50/80 to-orange-50 border-t border-orange-200 flex items-center justify-between gap-3 shrink-0 transition-all duration-300">
            <div class="flex items-center gap-3 min-w-0">
                @if($attachedProductPhoto)
                    <img src="{{ $attachedProductPhoto }}" alt="{{ $product->nama_barang }}" class="w-11 h-11 rounded-xl object-cover ring-1 ring-orange-200 bg-white shrink-0">
                @endif
                <div class="min-w-0">
                    <span class="text-[11px] font-bold text-orange-700 block">Otomatis terlampir</span>
                    <p class="text-sm font-semibold text-stone-900 truncate">{{ $product->nama_barang }}</p>
                    @if(isset($product->harga))
                        <p class="text-xs text-stone-600">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                    @endif
                </div>
            </div>
            <button type="button" id="detach-product" class="shrink-0 px-3 py-1.5 rounded-full bg-white ring-1 ring-orange-200 text-xs font-bold text-orange-700 hover:bg-orange-100 transition-colors cursor-pointer">
                Lepas
            </button>
        </div>
    @endif

    <!-- Komposer -->
    <div class="shrink-0">
        @if($isAdminPartner)
            <div class="p-4 border-t border-amber-200 bg-amber-50 text-center text-xs font-medium text-amber-800">
                Pesan resmi dari Admin bersifat satu arah dan tidak dapat dibalas.
            </div>
        @else
            <div id="reply-preview-bar" class="hidden px-4 sm:px-6 py-2 bg-orange-50/90 border-t border-orange-200 items-center justify-between gap-3 shrink-0">
                <div class="min-w-0 flex-1 border-l-4 border-orange-500 pl-2.5">
                    <p id="reply-preview-author" class="text-[11px] font-bold leading-tight text-orange-700 truncate"></p>
                    <p id="reply-preview-text" class="text-xs text-stone-600 reply-quote-clamp leading-tight"></p>
                </div>
                <button type="button" id="cancel-reply-btn" aria-label="Batalkan balasan" class="shrink-0 w-7 h-7 rounded-full bg-white ring-1 ring-orange-200 text-stone-500 hover:text-orange-700 flex items-center justify-center text-sm font-bold cursor-pointer">
                    &times;
                </button>
            </div>

            <form id="chat-form" action="{{ route('mahasiswa.chat.store', $user->id) }}" method="POST" class="border-t border-orange-100 bg-white p-3 sm:p-4 space-y-2.5">
                @csrf
                <input type="hidden" id="reply-to-id-input" name="reply_to_id" value="">
                @if($product)
                    <input type="hidden" id="attached-product-id" name="product_id" value="{{ $product->id }}">
                @endif

                <div class="flex gap-2 overflow-x-auto -mx-1 px-1" style="scrollbar-width:none" aria-label="Balasan cepat">
                    @foreach($quickReplies as $reply)
                        <button type="button" data-quick="{{ $reply }}"
                            class="quick-reply shrink-0 px-3.5 py-1.5 rounded-full bg-orange-50 hover:bg-gradient-to-r hover:from-orange-500 hover:to-amber-500 text-orange-700 hover:text-white text-xs font-semibold whitespace-nowrap transition-all cursor-pointer">
                            {{ $reply }}
                        </button>
                    @endforeach
                </div>

                <div class="flex items-end gap-2">
                    <div class="relative flex-1 min-w-0 bg-orange-50/60 border border-orange-200 rounded-3xl pl-4 pr-3.5 py-2.5 focus-within:bg-white focus-within:ring-4 focus-within:ring-orange-200 focus-within:border-orange-500 transition-all">
                        <textarea
                            id="chat-body"
                            name="body"
                            rows="1"
                            placeholder="Tulis pesan..."
                            required
                            class="block w-full resize-none overflow-y-hidden max-h-[112px] bg-transparent border-0 p-0 pr-2 text-sm leading-relaxed text-stone-800 placeholder:text-stone-400 focus:outline-none focus:ring-0"
                        >{{ old('body', $product ? 'Halo kak, apakah ' . $product->nama_barang . ' masih tersedia?' : '') }}</textarea>

                        <!-- Stick scroll custom tanpa panah atas/bawah -->
                        <div id="chat-scroll-track" aria-hidden="true"
                             class="pointer-events-none opacity-0 transition-opacity duration-200 absolute right-1.5 top-3 bottom-3 w-1 rounded-full">
                            <span id="chat-scroll-thumb" class="block w-full rounded-full bg-orange-400 hover:bg-orange-500 transition-colors cursor-pointer"></span>
                        </div>
                    </div>

                    <button type="submit" id="chat-send" aria-label="Kirim pesan"
                        class="w-12 h-12 shrink-0 rounded-full bg-gradient-to-br from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white shadow-lg shadow-orange-300/50 flex items-center justify-center hover:scale-105 active:scale-95 disabled:opacity-40 disabled:pointer-events-none transition-all cursor-pointer">
                        <span class="send-wiggle inline-flex items-center justify-center">
                            <svg id="send-icon" class="w-5 h-5 rotate-45 translate-x-[1.5px] -translate-y-[1.5px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                        </span>
                    </button>
                </div>
                <p class="hidden sm:block text-[11px] text-stone-400 px-2">Enter untuk kirim, Shift+Enter untuk baris baru.</p>
            </form>
        @endif
    </div>
</div>

<!-- Pop-up Laporan -->
@if($canReport)
<div id="reportModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4 bg-stone-950/60 backdrop-blur-md" role="dialog" aria-modal="true" aria-labelledby="reportTitle">
    <div id="reportBox" class="bg-white rounded-[2rem] max-w-md w-full shadow-2xl overflow-hidden opacity-0 translate-y-4 transition-all duration-300">
        <div class="px-6 py-5 bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white flex items-start justify-between gap-3">
            <div>
                <h3 id="reportTitle" class="font-display text-lg font-extrabold flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/></svg>
                    Laporkan
                </h3>
                <p class="text-xs text-orange-50/95 mt-1">Pilih target dan alasan laporan</p>
            </div>
            <button type="button" onclick="closeReportModal()" aria-label="Tutup pop-up laporan" class="shrink-0 w-9 h-9 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>

        <form action="{{ route('mahasiswa.reports.store') }}" method="POST" class="p-6 space-y-5">
            @csrf
            <input type="hidden" name="reported_user_id" value="{{ $user->id }}">
            @if($chatProduct)
                <input type="hidden" name="product_id" value="{{ $chatProduct->id }}">
            @endif
            <input type="hidden" name="target_type" id="reportTargetTypeInput" value="">

            <div>
                <span class="block text-xs font-bold text-stone-700 mb-2 uppercase tracking-widest">1. Pilih Target</span>
                <div class="grid grid-cols-2 gap-2.5">
                    @if($chatProduct)
                        <button type="button" id="selectTargetProductBtn" onclick="chooseReportTarget('product')" class="group p-3.5 rounded-2xl border border-stone-200 bg-white hover:border-orange-300 hover:bg-orange-50/50 text-left transition-all cursor-pointer">
                            <div class="flex items-center gap-1.5 text-sm font-bold text-stone-900">
                                <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                Barang
                            </div>
                            <div class="text-xs text-stone-500 truncate mt-1">{{ $chatProduct->nama_barang }}</div>
                        </button>
                    @else
                        <div class="p-3.5 rounded-2xl border border-stone-200/70 bg-stone-50/70 text-left opacity-55 select-none">
                            <div class="flex items-center gap-1.5 text-sm font-bold text-stone-500">
                                <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                Barang
                            </div>
                            <div class="text-xs text-stone-400 truncate mt-1">Tidak ada produk</div>
                        </div>
                    @endif

                    <button type="button" id="selectTargetUserBtn" onclick="chooseReportTarget('user')" class="group p-3.5 rounded-2xl border border-stone-200 bg-white hover:border-orange-300 hover:bg-orange-50/50 text-left transition-all cursor-pointer">
                        <div class="flex items-center gap-1.5 text-sm font-bold text-stone-900">
                            <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Pengguna
                        </div>
                        <div class="text-xs text-stone-500 truncate mt-1">{{ $user->name }}</div>
                    </button>
                </div>
            </div>

            <div id="reportReasonSection" class="hidden space-y-3">
                <span class="block text-xs font-bold text-stone-700 uppercase tracking-widest">2. Pilih Alasan</span>
                <div id="reportReasonOptionsList" class="space-y-1.5 max-h-56 overflow-y-auto pr-1"></div>
                <div id="reportOtherInputWrapper" class="hidden pt-1">
                    <textarea id="reportCustomReason" name="custom_reason" rows="2" placeholder="Jelaskan alasan laporan Anda..." class="w-full px-4 py-3 text-sm text-stone-800 bg-stone-50 border border-stone-200 rounded-xl focus:bg-white focus:outline-none focus:ring-4 focus:ring-orange-200/70 focus:border-orange-500 transition-all resize-none"></textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-stone-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeReportModal()" class="px-5 py-2.5 rounded-full ring-1 ring-stone-200 text-stone-600 hover:bg-stone-50 text-sm font-bold transition-colors cursor-pointer">Batal</button>
                <button type="submit" id="submitReportBtn" disabled class="btn-shine px-6 py-2.5 rounded-full bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 disabled:opacity-40 disabled:cursor-not-allowed text-white text-sm font-bold shadow-md shadow-orange-500/25 transition-all cursor-pointer">Kirim</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-autodismiss]').forEach(function (el) {
            const close = () => { el.style.opacity = '0'; el.style.maxHeight = '0px'; el.style.paddingTop = '0'; el.style.paddingBottom = '0'; setTimeout(() => el.remove(), 300); };
            el.querySelector('[data-dismiss]')?.addEventListener('click', close);
            setTimeout(close, 5000);
        });

        const chatBox = document.getElementById('chat-messages-container');
        const bottomBtn = document.getElementById('scroll-bottom-btn');
        const pollMessagesUrl = @json(route('mahasiswa.chat.poll', $user->id));
        const deleteBaseUrl = @json(url('/chat/pesan'));
        const partnerDisplayName = @json($displayPartnerName);
        const isAdminPartner = @json($isAdminPartner);
        const csrfToken = @json(csrf_token());

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        const nearBottom = () => !chatBox || (chatBox.scrollHeight - chatBox.scrollTop - chatBox.clientHeight < 120);
        const syncBtn = function () {
            if (!bottomBtn || !chatBox) return;
            const show = !nearBottom();
            bottomBtn.classList.toggle('opacity-0', !show);
            bottomBtn.classList.toggle('translate-y-2', !show);
            bottomBtn.classList.toggle('pointer-events-none', !show);
        };

        function scrollToLatestInstant() {
            if (!chatBox) return;
            chatBox.style.scrollBehavior = 'auto';
            chatBox.scrollTop = chatBox.scrollHeight;
            requestAnimationFrame(() => {
                chatBox.scrollTop = chatBox.scrollHeight;
                chatBox.style.scrollBehavior = '';
                syncBtn();
            });
        }

        if (chatBox) {
            scrollToLatestInstant();
            window.addEventListener('load', scrollToLatestInstant);
            chatBox.addEventListener('scroll', syncBtn, { passive: true });
            bottomBtn?.addEventListener('click', () => chatBox.scrollTo({ top: chatBox.scrollHeight, behavior: 'smooth' }));
        }

        // ═══ Message Dropdown, Reply & Delete ═══
        const replyInput = document.getElementById('reply-to-id-input');
        const replyBar = document.getElementById('reply-preview-bar');
        const replyAuthorEl = document.getElementById('reply-preview-author');
        const replyTextEl = document.getElementById('reply-preview-text');
        const cancelReplyBtn = document.getElementById('cancel-reply-btn');
        const body = document.getElementById('chat-body');

        function closeAllMessageMenus() {
            chatBox?.querySelectorAll('.msg-action-menu').forEach(menu => {
                menu.classList.add('hidden');
                menu.classList.remove('bottom-6', 'top-6', 'bottom-7', 'top-7');
            });
        }

        function positionMenuSmart(trigger, menu) {
            if (!trigger || !menu || !chatBox) return;
            const boxRect = chatBox.getBoundingClientRect();
            const trigRect = trigger.getBoundingClientRect();
            const spaceBelow = boxRect.bottom - trigRect.bottom;
            const openUpward = spaceBelow < 96;

            menu.classList.remove('top-6', 'bottom-6', 'top-7', 'bottom-7');
            if (openUpward) {
                menu.classList.add('bottom-6');
            } else {
                menu.classList.add('top-6');
            }
        }

        function setReplyTarget(id, author, text) {
            if (!replyInput || !replyBar) return;
            replyInput.value = id || '';
            if (replyAuthorEl) replyAuthorEl.textContent = 'Membalas ' + (author || '');
            if (replyTextEl) replyTextEl.textContent = text || '';
            replyBar.classList.toggle('hidden', !id);
            replyBar.classList.toggle('flex', Boolean(id));
            if (id && body) body.focus();
        }

        function clearReplyTarget() {
            setReplyTarget('', '', '');
        }

        cancelReplyBtn?.addEventListener('click', clearReplyTarget);

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.msg-menu-trigger') && !e.target.closest('.msg-action-menu')) {
                closeAllMessageMenus();
            }
        });

        chatBox?.addEventListener('click', async function (e) {
            const trigger = e.target.closest('.msg-menu-trigger');
            if (trigger) {
                e.stopPropagation();
                const menu = trigger.parentElement?.querySelector('.msg-action-menu');
                const willOpen = menu?.classList.contains('hidden');
                closeAllMessageMenus();
                if (menu && willOpen) {
                    positionMenuSmart(trigger, menu);
                    menu.classList.remove('hidden');
                }
                return;
            }

            const replyBtn = e.target.closest('.reply-msg-btn');
            if (replyBtn) {
                closeAllMessageMenus();
                setReplyTarget(
                    replyBtn.dataset.replyId || '',
                    replyBtn.dataset.replyAuthor || '',
                    replyBtn.dataset.replyText || ''
                );
                return;
            }

            const delBtn = e.target.closest('.delete-msg-btn');
            if (!delBtn) return;
            closeAllMessageMenus();
            const url = delBtn.dataset.deleteMsgUrl;
            if (!url) return;

            delBtn.disabled = true;
            delBtn.textContent = 'Menghapus...';

            try {
                const res = await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });
                if (res.ok) {
                    await fetchLiveMessages();
                } else {
                    delBtn.disabled = false;
                    delBtn.textContent = 'Delete';
                }
            } catch (err) {
                delBtn.disabled = false;
                delBtn.textContent = 'Delete';
            }
        });

        // ═══ Render & Polling Pesan Real-Time ═══
        let lastMessagesSignature = '';

        function buildMessageBubbleHtml(msg) {
            const isMe = Boolean(msg.is_me);
            const isRead = Boolean(msg.is_read);
            const isDeleted = Boolean(msg.is_deleted);
            const hasMenu = !isDeleted && (!isAdminPartner || isMe);

            let productHtml = '';
            if (!isDeleted && msg.product) {
                const imgHtml = msg.product.photo
                    ? `<img src="${escapeHtml(msg.product.photo)}" alt="${escapeHtml(msg.product.nama_barang)}" class="w-14 h-14 rounded-xl object-cover bg-orange-50 shrink-0 transition-transform duration-300 group-hover:scale-105">`
                    : '';
                const priceHtml = msg.product.harga_formatted
                    ? `<p class="font-display text-sm font-extrabold text-orange-600">${escapeHtml(msg.product.harga_formatted)}</p>`
                    : '';
                productHtml = `<a href="${escapeHtml(msg.product.url)}" class="group w-full p-3 rounded-2xl bg-white ring-1 ring-orange-200 hover:ring-orange-400 hover:shadow-md transition-all flex items-center gap-3">
                    ${imgHtml}
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold text-orange-600">Produk ditanyakan</p>
                        <p class="text-sm font-semibold text-stone-900 truncate">${escapeHtml(msg.product.nama_barang)}</p>
                        ${priceHtml}
                    </div>
                </a>`;
            }

            let bodyHtml = '';
            if (isDeleted) {
                bodyHtml = `<div class="px-3.5 py-2 rounded-2xl text-xs sm:text-sm italic ${isMe ? 'bg-orange-50/90 text-orange-700/80 ring-1 ring-orange-200/80 rounded-br-md' : 'bg-stone-100/90 text-stone-500 ring-1 ring-stone-200/80 rounded-bl-md'}">Pesan telah dihapus</div>`;
            } else if (msg.body) {
                let replyQuoteHtml = '';
                if (msg.reply_to) {
                    const rIsSelf = msg.reply_to.sender_name === 'Anda';
                    const quoteBoxStyle = isMe
                        ? `background: rgba(124, 45, 18, 0.22); border-left-color: ${rIsSelf ? '#fde047' : '#fed7aa'}; color: rgba(255,255,255,0.95);`
                        : `background: #fff7ed; border-left-color: ${rIsSelf ? '#ea580c' : '#c026d3'}; color: #44403c;`;
                    const quoteAuthorStyle = isMe
                        ? `color: ${rIsSelf ? '#fef08a' : '#ffedd5'};`
                        : `color: ${rIsSelf ? '#c2410c' : '#a21caf'};`;

                    replyQuoteHtml = `<div class="reply-quote-box" style="${quoteBoxStyle}">
                        <p class="font-bold text-[10px] leading-none truncate" style="${quoteAuthorStyle}">${escapeHtml(msg.reply_to.sender_name)}</p>
                        <p class="reply-quote-clamp">${escapeHtml(msg.reply_to.excerpt)}</p>
                    </div>`;
                }

                const replyOptionHtml = !isAdminPartner
                    ? `<button type="button"
                            data-reply-id="${msg.id}"
                            data-reply-author="${escapeHtml(isMe ? 'Anda' : partnerDisplayName)}"
                            data-reply-text="${escapeHtml(msg.body || (msg.product ? msg.product.nama_barang : ''))}"
                            class="reply-msg-btn w-full px-2.5 py-2 text-left font-semibold text-stone-700 hover:bg-orange-50 hover:text-orange-600 flex items-center gap-1.5 whitespace-nowrap transition-colors cursor-pointer">
                            <svg class="w-3 h-3 shrink-0 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                            <span>Reply</span>
                       </button>`
                    : '';

                const deleteOptionHtml = isMe
                    ? `<button type="button" data-delete-msg-url="${escapeHtml(deleteBaseUrl + '/' + msg.id)}" class="delete-msg-btn w-full px-2.5 py-2 text-left font-semibold text-red-600 hover:bg-red-50 flex items-center gap-1.5 whitespace-nowrap transition-colors cursor-pointer">
                            <svg class="w-3 h-3 shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            <span>Delete</span>
                       </button>`
                    : '';

                const menuHtml = hasMenu
                    ? `<button type="button" aria-label="Opsi pesan"
                            class="msg-menu-trigger opacity-0 group-hover/msg:opacity-100 focus:opacity-100 absolute top-1.5 right-1.5 w-5 h-5 rounded-full flex items-center justify-center transition-opacity cursor-pointer ${isMe ? 'text-white/85 hover:text-white hover:bg-black/15' : 'text-stone-400 hover:text-stone-700 hover:bg-stone-100'}">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                       </button>
                       <div class="msg-action-menu hidden absolute top-6 ${isMe ? 'right-0' : 'left-0'} z-30 min-w-[96px] rounded-xl bg-white/95 backdrop-blur-md border border-orange-200/80 shadow-md shadow-orange-950/10 divide-y divide-orange-100/90 text-[11px] leading-none text-stone-700 overflow-hidden">
                            ${replyOptionHtml}${deleteOptionHtml}
                       </div>`
                    : '';

                bodyHtml = `<div class="relative inline-flex flex-col max-w-full px-3.5 py-2 ${hasMenu ? 'pr-7' : ''} rounded-2xl text-sm leading-relaxed break-words whitespace-pre-line ${isMe ? 'bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white rounded-br-md shadow-md shadow-orange-300/40' : 'bg-white ring-1 ring-orange-100 text-stone-800 rounded-bl-md shadow-sm'}">${replyQuoteHtml}<span>${escapeHtml(msg.body)}</span>${menuHtml}</div>`;
            }

            const receiptHtml = isMe
                ? `<svg class="w-3.5 h-3.5 ${isRead ? 'text-orange-500' : 'text-stone-300'}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        ${isRead
                            ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2 13l4 4L16 7M10 15l2 2L22 7"/>'
                            : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>'}
                   </svg>
                   <span class="${isRead ? 'text-orange-600 font-semibold' : ''}">${isRead ? 'Dibaca' : 'Terkirim'}</span>`
                : '';

            return `<div class="flex ${isMe ? 'justify-end' : 'justify-start'}" data-msg-id="${msg.id}">
                <div class="group/msg relative max-w-[85%] sm:max-w-md space-y-1 ${isMe ? 'items-end' : 'items-start'} flex flex-col">
                    ${productHtml}
                    ${bodyHtml}
                    <div class="flex items-center gap-1 text-[10px] text-stone-400 px-1">
                        <span>${escapeHtml(msg.time)}</span>
                        ${receiptHtml}
                    </div>
                </div>
            </div>`;
        }

        function renderMessagesList(messages) {
            if (!chatBox || !Array.isArray(messages)) return;
            const sig = JSON.stringify(messages.map(m => [m.id, m.is_read, Boolean(m.is_deleted), m.reply_to ? m.reply_to.id : null]));
            if (sig === lastMessagesSignature) return;

            const wasNearBottom = nearBottom();
            const prevScrollTop = chatBox.scrollTop;
            lastMessagesSignature = sig;

            if (messages.length === 0) return;

            const groups = new Map();
            messages.forEach(m => {
                if (!groups.has(m.date_key)) {
                    groups.set(m.date_key, { label: m.date_label, items: [] });
                }
                groups.get(m.date_key).items.push(m);
            });

            let html = '';
            groups.forEach(group => {
                html += `<div class="space-y-3">
                    <div class="sticky top-0 z-10 flex justify-center my-1">
                        <span class="px-3.5 py-1 rounded-full bg-white/90 backdrop-blur ring-1 ring-orange-200/80 shadow-sm text-[11px] font-semibold text-stone-600">${escapeHtml(group.label)}</span>
                    </div>
                    ${group.items.map(buildMessageBubbleHtml).join('')}
                </div>`;
            });

            chatBox.innerHTML = html;

            if (wasNearBottom) {
                chatBox.scrollTo({ top: chatBox.scrollHeight, behavior: 'smooth' });
            } else {
                chatBox.scrollTop = prevScrollTop;
            }
            syncBtn();
        }

        async function fetchLiveMessages() {
            if (!chatBox || document.hidden) return;
            try {
                const res = await fetch(pollMessagesUrl + '?mark_read=1', {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) return;
                const data = await res.json();
                renderMessagesList(data.messages);
            } catch (e) { /* abaikan gangguan jaringan sementara */ }
        }

        setInterval(fetchLiveMessages, 2500);
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) fetchLiveMessages();
        });

        // ═══ Report Modal Logic ═══
        @if($canReport)
            const hasChatProduct = @json((bool) $chatProduct);
            const reasonsByTarget = {
                product: @json($productReasons),
                user: @json($userReasons),
            };

            const reportModal = document.getElementById('reportModal');
            const targetInput = document.getElementById('reportTargetTypeInput');
            const productBtn = document.getElementById('selectTargetProductBtn');
            const userBtn = document.getElementById('selectTargetUserBtn');
            const reasonSection = document.getElementById('reportReasonSection');
            const reasonOptionsList = document.getElementById('reportReasonOptionsList');
            const otherWrapper = document.getElementById('reportOtherInputWrapper');
            const customReasonInput = document.getElementById('reportCustomReason');
            const submitReportBtn = document.getElementById('submitReportBtn');

            function resetReasonSelection() {
                if (reasonOptionsList) reasonOptionsList.innerHTML = '';
                if (otherWrapper) otherWrapper.classList.add('hidden');
                if (customReasonInput) { customReasonInput.value = ''; customReasonInput.required = false; }
                if (submitReportBtn) submitReportBtn.disabled = true;
            }

            function handleReasonChange(selectedText) {
                const isOther = selectedText === 'Lainnya';
                if (otherWrapper) otherWrapper.classList.toggle('hidden', !isOther);
                if (customReasonInput) {
                    customReasonInput.required = isOther;
                    if (!isOther) customReasonInput.value = '';
                }
                if (submitReportBtn) submitReportBtn.disabled = false;
            }

            window.chooseReportTarget = function (type) {
                if (!reasonsByTarget[type]) return;
                if (targetInput) targetInput.value = type;

                productBtn?.classList.toggle('border-orange-500', type === 'product');
                productBtn?.classList.toggle('bg-orange-100/70', type === 'product');
                productBtn?.classList.toggle('ring-2', type === 'product');
                productBtn?.classList.toggle('ring-orange-200', type === 'product');

                userBtn?.classList.toggle('border-orange-500', type === 'user');
                userBtn?.classList.toggle('bg-orange-100/70', type === 'user');
                userBtn?.classList.toggle('ring-2', type === 'user');
                userBtn?.classList.toggle('ring-orange-200', type === 'user');

                resetReasonSelection();
                reasonSection?.classList.remove('hidden');

                reasonsByTarget[type].forEach((reasonText) => {
                    const label = document.createElement('label');
                    label.className = 'flex items-center gap-3 p-3 rounded-xl border border-stone-200 hover:border-orange-300 hover:bg-orange-50/40 text-sm text-stone-800 cursor-pointer transition-colors has-[:checked]:border-orange-400 has-[:checked]:bg-orange-50 has-[:checked]:ring-1 has-[:checked]:ring-orange-200';

                    const radio = document.createElement('input');
                    radio.type = 'radio';
                    radio.name = 'reason_option';
                    radio.value = reasonText;
                    radio.required = true;
                    radio.className = 'text-orange-500 focus:ring-orange-500 border-stone-300';
                    radio.addEventListener('change', () => handleReasonChange(reasonText));

                    const span = document.createElement('span');
                    span.className = reasonText === 'Lainnya' ? 'font-bold text-orange-700' : 'font-medium';
                    span.textContent = reasonText;

                    label.appendChild(radio);
                    label.appendChild(span);
                    reasonOptionsList?.appendChild(label);
                });
            };

            window.openReportModal = function () {
                if (!reportModal) return;
                if (targetInput) targetInput.value = '';
                productBtn?.classList.remove('border-orange-500', 'bg-orange-100/70', 'ring-2', 'ring-orange-200');
                userBtn?.classList.remove('border-orange-500', 'bg-orange-100/70', 'ring-2', 'ring-orange-200');
                reasonSection?.classList.add('hidden');
                resetReasonSelection();

                if (!hasChatProduct) {
                    window.chooseReportTarget('user');
                }

                reportModal.classList.remove('hidden');
                requestAnimationFrame(() => reportModal.classList.add('open'));
            };

            window.closeReportModal = function () {
                if (!reportModal) return;
                reportModal.classList.remove('open');
                setTimeout(() => reportModal.classList.add('hidden'), 250);
            };

            reportModal?.addEventListener('click', function (e) {
                if (e.target === reportModal) window.closeReportModal();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && reportModal && !reportModal.classList.contains('hidden')) {
                    window.closeReportModal();
                }
            });
        @endif

        const form = document.getElementById('chat-form');
        const sendBtn = document.getElementById('chat-send');
        const scrollTrack = document.getElementById('chat-scroll-track');
        const scrollThumb = document.getElementById('chat-scroll-thumb');
        if (!form || !body || !sendBtn) return;

        const prefilled = body.value;
        const maxH = 112;
        let isSending = false;

        function syncThumb() {
            if (!scrollTrack || !scrollThumb) return;
            const isOverflow = body.scrollHeight > maxH + 1;
            scrollTrack.classList.toggle('opacity-0', !isOverflow);
            scrollTrack.classList.toggle('pointer-events-none', !isOverflow);
            if (!isOverflow) return;

            const trackH = scrollTrack.clientHeight;
            if (trackH <= 0) return;

            const thumbH = Math.max(24, Math.round((body.clientHeight / body.scrollHeight) * trackH));
            const maxScroll = Math.max(1, body.scrollHeight - body.clientHeight);
            const maxTop = Math.max(0, trackH - thumbH);
            const thumbTop = Math.min(maxTop, Math.max(0, Math.round((body.scrollTop / maxScroll) * maxTop)));

            scrollThumb.style.height = thumbH + 'px';
            scrollThumb.style.transform = 'translateY(' + thumbTop + 'px)';
        }

        function sync() {
            const prevScroll = body.scrollTop;
            body.style.height = 'auto';
            if (body.scrollHeight > maxH) {
                body.style.height = maxH + 'px';
                body.style.overflowY = 'auto';
                body.scrollTop = prevScroll;
            } else {
                body.style.height = body.scrollHeight + 'px';
                body.style.overflowY = 'hidden';
            }
            sendBtn.disabled = isSending || body.value.trim() === '';
            syncThumb();
        }
        body.addEventListener('input', sync);
        body.addEventListener('scroll', syncThumb, { passive: true });
        window.addEventListener('resize', syncThumb);
        sync();

        if (scrollTrack && scrollThumb) {
            let dragging = false;
            let startY = 0;
            let startScroll = 0;

            scrollTrack.addEventListener('pointerdown', function (e) {
                if (body.scrollHeight <= maxH + 1) return;
                e.preventDefault();
                dragging = true;
                startY = e.clientY;
                startScroll = body.scrollTop;
                scrollTrack.setPointerCapture(e.pointerId);
            });

            scrollTrack.addEventListener('pointermove', function (e) {
                if (!dragging) return;
                const trackH = scrollTrack.clientHeight;
                const thumbH = scrollThumb.offsetHeight;
                const maxTop = Math.max(1, trackH - thumbH);
                const maxScroll = Math.max(1, body.scrollHeight - body.clientHeight);
                const deltaY = e.clientY - startY;
                body.scrollTop = startScroll + (deltaY / maxTop) * maxScroll;
                syncThumb();
            });

            const stopDrag = function () { dragging = false; };
            scrollTrack.addEventListener('pointerup', stopDrag);
            scrollTrack.addEventListener('pointercancel', stopDrag);
        }

        body.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) {
                e.preventDefault();
                if (!isSending && body.value.trim() !== '') form.requestSubmit();
            }
        });

        document.querySelectorAll('.quick-reply').forEach(function (chip) {
            chip.addEventListener('click', function () {
                const text = chip.dataset.quick;
                const current = body.value.trim();
                body.value = (!current || current === prefilled.trim()) ? text : current + ' ' + text;
                sync();
                body.focus();
                body.setSelectionRange(body.value.length, body.value.length);
            });
        });

        const attached = document.getElementById('attached-product');
        const attachedId = document.getElementById('attached-product-id');
        function dismissAttachment() {
            attachedId?.remove();
            if (attached) {
                attached.style.opacity = '0';
                attached.style.maxHeight = attached.offsetHeight + 'px';
                requestAnimationFrame(() => { attached.style.maxHeight = '0px'; attached.style.paddingTop = '0'; attached.style.paddingBottom = '0'; });
                setTimeout(() => attached.remove(), 320);
            }
        }
        document.getElementById('detach-product')?.addEventListener('click', dismissAttachment);

        // Kirim pesan via AJAX tanpa reload halaman
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            if (isSending || body.value.trim() === '') return;

            isSending = true;
            sendBtn.disabled = true;
            const sendIcon = document.getElementById('send-icon');
            sendIcon?.classList.add('animate-pulse');

            try {
                const formData = new FormData(form);
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: formData,
                });

                if (!res.ok) {
                    form.submit();
                    return;
                }

                body.value = '';
                clearReplyTarget();
                dismissAttachment();
                await fetchLiveMessages();
                if (chatBox) {
                    chatBox.scrollTo({ top: chatBox.scrollHeight, behavior: 'smooth' });
                }
            } catch (err) {
                form.submit();
            } finally {
                isSending = false;
                sendIcon?.classList.remove('animate-pulse');
                sync();
                body.focus();
            }
        });

        body.focus();
        body.setSelectionRange(body.value.length, body.value.length);
    });
</script>
@endpush
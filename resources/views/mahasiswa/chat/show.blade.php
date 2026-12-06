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
        @keyframes bubbleIn { from { opacity: 0; transform: translateY(10px) scale(.97); } to { opacity: 1; transform: none; } }
        .bubble-in { animation: bubbleIn .35s cubic-bezier(.22, 1, .36, 1) both; }
        #chat-messages-container { scroll-behavior: smooth; }
        #chat-messages-container::-webkit-scrollbar { width: 6px; }
        #chat-messages-container::-webkit-scrollbar-thumb { background: #fdba74; border-radius: 9999px; }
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

        <div class="relative min-w-0">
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
    </div>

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
                            $msgProductPhoto = $resolveProductPhoto($msg->product);
                        @endphp
                        <div class="bubble-in flex {{ $isMe ? 'justify-end' : 'justify-start' }}" style="animation-delay: {{ min($loop->index, 8) * 30 }}ms">
                            <div class="max-w-[85%] sm:max-w-md space-y-1.5 {{ $isMe ? 'items-end' : 'items-start' }} flex flex-col">

                                @if($msg->product)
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

                                @if($msg->body)
                                    <div class="px-4 py-2.5 rounded-3xl text-sm leading-relaxed break-words whitespace-pre-line {{ $isMe ? 'bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white rounded-br-md shadow-md shadow-orange-300/40' : 'bg-white ring-1 ring-orange-100 text-stone-800 rounded-bl-md shadow-sm' }}">{{ $msg->body }}</div>
                                @endif

                                <div class="flex items-center gap-1 text-[10px] text-stone-400">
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
            <form id="chat-form" action="{{ route('mahasiswa.chat.store', $user->id) }}" method="POST" class="border-t border-orange-100 bg-white p-3 sm:p-4 space-y-2.5">
                @csrf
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
                    <textarea
                        id="chat-body"
                        name="body"
                        rows="1"
                        placeholder="Tulis pesan..."
                        required
                        class="flex-1 resize-none max-h-32 px-4 py-3 text-sm text-stone-800 placeholder:text-stone-400 bg-orange-50/60 border border-orange-200 rounded-3xl focus:bg-white focus:outline-none focus:ring-4 focus:ring-orange-200 focus:border-orange-500 transition-all"
                    >{{ old('body', $product ? 'Halo kak, apakah ' . $product->nama_barang . ' masih tersedia?' : '') }}</textarea>

                    <button type="submit" id="chat-send" aria-label="Kirim pesan"
                        class="w-12 h-12 shrink-0 rounded-full bg-gradient-to-br from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white shadow-lg shadow-orange-300/50 flex items-center justify-center hover:scale-105 active:scale-95 disabled:opacity-40 disabled:pointer-events-none transition-all cursor-pointer">
                        <svg id="send-icon" class="w-5 h-5 -rotate-45 -mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    </button>
                </div>
                <p class="hidden sm:block text-[11px] text-stone-400 px-2">Enter untuk kirim, Shift+Enter untuk baris baru.</p>
            </form>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chatBox = document.getElementById('chat-messages-container');
        const bottomBtn = document.getElementById('scroll-bottom-btn');

        // Langsung ke pesan terbaru saat dibuka
        if (chatBox) {
            chatBox.style.scrollBehavior = 'auto';
            chatBox.scrollTop = chatBox.scrollHeight;
            chatBox.style.scrollBehavior = '';

            const nearBottom = () => chatBox.scrollHeight - chatBox.scrollTop - chatBox.clientHeight < 120;
            const syncBtn = function () {
                if (!bottomBtn) return;
                const show = !nearBottom();
                bottomBtn.classList.toggle('opacity-0', !show);
                bottomBtn.classList.toggle('translate-y-2', !show);
                bottomBtn.classList.toggle('pointer-events-none', !show);
            };
            chatBox.addEventListener('scroll', syncBtn, { passive: true });
            bottomBtn?.addEventListener('click', () => chatBox.scrollTo({ top: chatBox.scrollHeight, behavior: 'smooth' }));
            syncBtn();
        }

        const form = document.getElementById('chat-form');
        const body = document.getElementById('chat-body');
        const sendBtn = document.getElementById('chat-send');
        if (!form || !body || !sendBtn) return;

        const prefilled = body.value;

        // Tinggi kolom pesan mengikuti isi, tombol kirim aktif hanya jika ada teks
        function sync() {
            body.style.height = 'auto';
            body.style.height = Math.min(body.scrollHeight, 128) + 'px';
            sendBtn.disabled = body.value.trim() === '';
        }
        body.addEventListener('input', sync);
        sync();

        // Enter kirim, Shift+Enter baris baru
        body.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) {
                e.preventDefault();
                if (body.value.trim() !== '') form.requestSubmit();
            }
        });

        // Balasan cepat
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

        // Lepas lampiran produk (tidak ikut terkirim)
        const attached = document.getElementById('attached-product');
        const attachedId = document.getElementById('attached-product-id');
        document.getElementById('detach-product')?.addEventListener('click', function () {
            attachedId?.remove();
            if (attached) {
                attached.style.opacity = '0';
                attached.style.maxHeight = attached.offsetHeight + 'px';
                requestAnimationFrame(() => { attached.style.maxHeight = '0px'; attached.style.paddingTop = '0'; attached.style.paddingBottom = '0'; });
                setTimeout(() => attached.remove(), 320);
            }
        });

        // Status mengirim
        form.addEventListener('submit', function () {
            sendBtn.disabled = true;
            document.getElementById('send-icon').classList.add('animate-pulse');
        });

        body.focus();
        body.setSelectionRange(body.value.length, body.value.length);
    });
</script>
@endpush
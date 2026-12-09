@extends('layouts.app')

@section('title', 'Daftar Pesan - Jualin PCR')

@push('styles')
    <style>
        @keyframes rowIn { from { opacity: 0; transform: translateX(-10px); } to { opacity: 1; transform: none; } }
        .row-in { animation: rowIn .4s cubic-bezier(.22, 1, .36, 1) both; }
    </style>
@endpush

@section('content')
@php
    $totalUnread = collect($conversations)->sum(fn ($c) => (int) ($c['unread_count'] ?? 0));
@endphp

<div class="max-w-3xl mx-auto h-[min(720px,calc(100vh-170px))] min-h-[480px] bg-white rounded-[2rem] ring-1 ring-orange-100 shadow-xl shadow-orange-200/40 overflow-hidden flex flex-col">

    <!-- Header -->
    <div class="relative px-6 pt-5 pb-4 bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white shrink-0 overflow-hidden">
        <div class="pointer-events-none absolute -right-10 -top-16 w-48 h-48 rounded-full bg-amber-200/40 blur-3xl"></div>
        <div class="relative flex items-center justify-between gap-3">
            <div class="min-w-0">
                <h1 class="font-display text-2xl font-extrabold tracking-tight">Pesan</h1>
                <p id="inbox-unread-summary" class="text-xs text-orange-50/95 mt-0.5">
                    @if($totalUnread > 0)
                        {{ $totalUnread }} pesan belum dibaca
                    @else
                        Semua pesan sudah dibaca
                    @endif
                </p>
            </div>
            <a href="{{ route('mahasiswa.dashboard') }}"
               class="shrink-0 inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white/15 hover:bg-white/25 ring-1 ring-white/30 text-xs font-bold transition-all">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                Katalog
            </a>
        </div>

        <div id="inbox-controls" class="{{ count($conversations) > 0 ? '' : 'hidden' }} relative mt-4 flex flex-col sm:flex-row gap-2.5">
            <div class="relative flex-1">
                <svg class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-orange-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input id="chat-search" type="search" autocomplete="off" placeholder="Cari percakapan"
                    class="w-full pl-10 pr-4 py-2.5 text-sm text-stone-800 placeholder:text-stone-400 bg-white/95 rounded-full border-0 focus:outline-none focus:ring-4 focus:ring-white/40 transition-all">
            </div>
            <div class="inline-flex p-1 rounded-full bg-white/15 ring-1 ring-white/25 self-start sm:self-auto" role="group" aria-label="Filter pesan">
                <button type="button" data-filter="all" class="chat-filter px-4 py-1.5 rounded-full text-xs font-bold transition-all cursor-pointer">Semua</button>
                <button type="button" data-filter="unread" class="chat-filter px-4 py-1.5 rounded-full text-xs font-bold transition-all cursor-pointer">Belum dibaca</button>
            </div>
        </div>
    </div>

    <!-- Daftar percakapan -->
    <div id="chat-list" class="flex-1 overflow-y-auto divide-y divide-orange-100/70">
        @forelse($conversations as $item)
            @php
                $partner = $item['partner'];
                $lastMsg = $item['latest_message'];
                $unread = $item['unread_count'];
                $isAdminPartner = ($partner->role ?? '') === 'admin'
                    || (method_exists($partner, 'isAdmin') && $partner->isAdmin())
                    || ($lastMsg->is_from_admin ?? false);

                $adminFixedPhoto = asset('images/logosaja.png');
                $partnerAvatar = $isAdminPartner
                    ? $adminFixedPhoto
                    : (!empty($partner->avatar) ? asset('storage/' . $partner->avatar) : null);

                $partnerInitial = $isAdminPartner
                    ? 'A'
                    : mb_strtoupper(mb_substr(trim((string) ($partner->name ?? 'M')), 0, 1));

                $displayName = $isAdminPartner ? 'ADMIN JUALIN' : $partner->name;
                $ts = $lastMsg->created_at;
                $timeLabel = $ts->isToday() ? $ts->format('H:i') : ($ts->isYesterday() ? 'Kemarin' : $ts->format('d/m/y'));
                $preview = $lastMsg->body ?: ($lastMsg->product ? 'Produk dilampirkan' : '');
            @endphp

            <a href="{{ route('mahasiswa.chat.show', $partner->id) }}"
               class="chat-row row-in group relative flex items-center justify-between gap-4 px-5 sm:px-6 py-4 hover:bg-gradient-to-r hover:from-orange-50 hover:to-amber-50/40 transition-colors"
               style="animation-delay: {{ min($loop->index, 10) * 40 }}ms"
               data-name="{{ \Illuminate\Support\Str::lower($displayName . ' ' . ($lastMsg->product->nama_barang ?? '') . ' ' . $preview) }}"
               data-unread="{{ $unread > 0 ? '1' : '0' }}">

                <span class="absolute left-0 top-3 bottom-3 w-1 rounded-r-full bg-gradient-to-b from-orange-500 to-amber-500 {{ $unread > 0 ? 'opacity-100' : 'opacity-0 group-hover:opacity-60' }} transition-opacity"></span>

                <div class="flex items-center gap-3.5 min-w-0 flex-1">
                    <div class="relative shrink-0">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-orange-400 via-orange-500 to-amber-600 text-white font-bold flex items-center justify-center overflow-hidden ring-2 {{ $unread > 0 ? 'ring-orange-400' : 'ring-orange-100' }} shadow-sm transition-transform duration-300 group-hover:scale-105">
                            @if($partnerAvatar)
                                <img src="{{ $partnerAvatar }}" alt="{{ $displayName }}" class="w-full h-full object-cover">
                            @else
                                <span class="select-none">{{ $partnerInitial }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-1.5 min-w-0">
                            <p class="text-sm {{ $unread > 0 ? 'font-extrabold' : 'font-bold' }} text-stone-900 truncate {{ $isAdminPartner ? 'tracking-wide' : '' }}">{{ $displayName }}</p>
                            @if($isAdminPartner)
                                <span title="Akun Resmi Admin Jualin" aria-label="Akun Resmi Admin Jualin" class="inline-flex items-center justify-center shrink-0 text-orange-500">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 1.5l2.35 1.97 3.05-.37.75 2.98 2.86 1.15-.78 2.97 1.77 2.5-2.18 2.15.27 3.06-3.03.52-1.52 2.68L12 22.5l-2.35-1.97-3.05.37-.75-2.98-2.86-1.15.78-2.97-1.77-2.5 2.18-2.15-.27-3.06 3.03-.52L8.75 2l3.25-.5zm4.03 8.22a.75.75 0 00-1.06-1.06l-4.22 4.22-1.72-1.72a.75.75 0 00-1.06 1.06l2.25 2.25c.3.29.77.29 1.06 0l4.75-4.75z" />
                                    </svg>
                                </span>
                            @endif

                            @if($lastMsg->product)
                                <span class="hidden sm:inline-block text-[11px] px-2 py-0.5 rounded-full bg-orange-100 text-orange-700 font-semibold truncate max-w-[170px]">
                                    {{ $lastMsg->product->nama_barang }}
                                </span>
                            @endif
                        </div>

                        <p class="text-[13px] {{ $unread > 0 ? 'font-semibold text-stone-900' : 'text-stone-500' }} truncate mt-0.5">
                            {{ $lastMsg->sender_id === auth()->id() ? 'Anda: ' : '' }}{{ $preview }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-col items-end gap-1.5 shrink-0">
                    <span class="text-[11px] {{ $unread > 0 ? 'text-orange-600 font-bold' : 'text-stone-400' }}">{{ $timeLabel }}</span>
                    @if($unread > 0)
                        <span class="min-w-[22px] h-[22px] px-1.5 rounded-full bg-gradient-to-r from-orange-500 to-amber-500 text-white text-[11px] font-bold flex items-center justify-center shadow-md shadow-orange-300/50">{{ $unread }}</span>
                    @else
                        <span class="h-[22px]"></span>
                    @endif
                </div>
            </a>
        @empty
            <div id="inbox-empty-state" class="h-full flex flex-col items-center justify-center px-6 text-center">
                <div class="w-16 h-16 rounded-3xl bg-orange-100 text-orange-500 flex items-center justify-center rotate-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <p class="font-display text-lg font-bold text-stone-800 mt-4">Belum ada percakapan</p>
                <p class="text-sm text-stone-500 mt-1">Buka detail barang, lalu hubungi penjualnya.</p>
                <a href="{{ route('mahasiswa.dashboard') }}" class="mt-5 px-6 py-2.5 rounded-full bg-gradient-to-r from-orange-500 to-amber-500 text-white text-sm font-bold shadow-md shadow-orange-300/50 hover:-translate-y-0.5 transition-all">Jelajahi katalog</a>
            </div>
        @endforelse

        <div id="chat-no-result" class="hidden h-full min-h-[200px] flex-col items-center justify-center px-6 text-center">
            <p class="font-display text-lg font-bold text-stone-800">Tidak ada percakapan yang cocok</p>
            <p class="text-sm text-stone-500 mt-1">Coba kata kunci lain atau ubah filter.</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chatList = document.getElementById('chat-list');
        const controls = document.getElementById('inbox-controls');
        const search = document.getElementById('chat-search');
        const empty = document.getElementById('chat-no-result');
        const summaryEl = document.getElementById('inbox-unread-summary');
        const filterBtns = Array.from(document.querySelectorAll('.chat-filter'));
        let filter = 'all';
        let lastInboxSignature = '';

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function paintFilters() {
            filterBtns.forEach(function (b) {
                const on = b.dataset.filter === filter;
                b.className = 'chat-filter px-4 py-1.5 rounded-full text-xs font-bold transition-all cursor-pointer ' +
                    (on ? 'bg-white text-orange-600 shadow-sm' : 'text-white/90 hover:bg-white/15');
                b.setAttribute('aria-pressed', on);
            });
        }

        function apply() {
            const rows = Array.from(document.querySelectorAll('.chat-row'));
            if (!rows.length) return;
            const q = search ? search.value.trim().toLowerCase() : '';
            let shown = 0;
            rows.forEach(function (row) {
                const ok = (!q || row.dataset.name.indexOf(q) !== -1) && (filter === 'all' || row.dataset.unread === '1');
                row.classList.toggle('hidden', !ok);
                if (ok) shown++;
            });
            if (empty) {
                empty.classList.toggle('hidden', shown !== 0);
                empty.classList.toggle('flex', shown === 0);
            }
        }

        function renderConversationRow(c) {
            const unread = Number(c.unread_count || 0);
            const avatarHtml = c.avatar
                ? `<img src="${escapeHtml(c.avatar)}" alt="${escapeHtml(c.display_name)}" class="w-full h-full object-cover">`
                : `<span class="select-none">${escapeHtml(c.initial)}</span>`;

            const adminBadge = c.is_admin
                ? `<span title="Akun Resmi Admin Jualin" aria-label="Akun Resmi Admin Jualin" class="inline-flex items-center justify-center shrink-0 text-orange-500">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 1.5l2.35 1.97 3.05-.37.75 2.98 2.86 1.15-.78 2.97 1.77 2.5-2.18 2.15.27 3.06-3.03.52-1.52 2.68L12 22.5l-2.35-1.97-3.05.37-.75-2.98-2.86-1.15.78-2.97-1.77-2.5 2.18-2.15-.27-3.06 3.03-.52L8.75 2l3.25-.5zm4.03 8.22a.75.75 0 00-1.06-1.06l-4.22 4.22-1.72-1.72a.75.75 0 00-1.06 1.06l2.25 2.25c.3.29.77.29 1.06 0l4.75-4.75z" />
                        </svg>
                   </span>`
                : '';

            const productChip = c.product_name
                ? `<span class="hidden sm:inline-block text-[11px] px-2 py-0.5 rounded-full bg-orange-100 text-orange-700 font-semibold truncate max-w-[170px]">${escapeHtml(c.product_name)}</span>`
                : '';

            const unreadBadge = unread > 0
                ? `<span class="min-w-[22px] h-[22px] px-1.5 rounded-full bg-gradient-to-r from-orange-500 to-amber-500 text-white text-[11px] font-bold flex items-center justify-center shadow-md shadow-orange-300/50">${unread}</span>`
                : `<span class="h-[22px]"></span>`;

            return `<a href="${escapeHtml(c.url)}"
                       class="chat-row group relative flex items-center justify-between gap-4 px-5 sm:px-6 py-4 hover:bg-gradient-to-r hover:from-orange-50 hover:to-amber-50/40 transition-colors"
                       data-name="${escapeHtml(c.search_blob)}"
                       data-unread="${unread > 0 ? '1' : '0'}">
                        <span class="absolute left-0 top-3 bottom-3 w-1 rounded-r-full bg-gradient-to-b from-orange-500 to-amber-500 ${unread > 0 ? 'opacity-100' : 'opacity-0 group-hover:opacity-60'} transition-opacity"></span>
                        <div class="flex items-center gap-3.5 min-w-0 flex-1">
                            <div class="relative shrink-0">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-orange-400 via-orange-500 to-amber-600 text-white font-bold flex items-center justify-center overflow-hidden ring-2 ${unread > 0 ? 'ring-orange-400' : 'ring-orange-100'} shadow-sm transition-transform duration-300 group-hover:scale-105">
                                    ${avatarHtml}
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5 min-w-0">
                                    <p class="text-sm ${unread > 0 ? 'font-extrabold' : 'font-bold'} text-stone-900 truncate ${c.is_admin ? 'tracking-wide' : ''}">${escapeHtml(c.display_name)}</p>
                                    ${adminBadge}
                                    ${productChip}
                                </div>
                                <p class="text-[13px] ${unread > 0 ? 'font-semibold text-stone-900' : 'text-stone-500'} truncate mt-0.5">
                                    ${c.is_mine ? 'Anda: ' : ''}${escapeHtml(c.preview)}
                                </p>
                            </div>
                        </div>
                        <div class="flex flex-col items-end gap-1.5 shrink-0">
                            <span class="text-[11px] ${unread > 0 ? 'text-orange-600 font-bold' : 'text-stone-400'}">${escapeHtml(c.time_label)}</span>
                            ${unreadBadge}
                        </div>
                    </a>`;
        }

        window.addEventListener('jualin:inbox-updated', function (e) {
            const data = e.detail;
            if (!data || !chatList) return;

            const sig = JSON.stringify(data.conversations || []);
            if (sig === lastInboxSignature) return;
            lastInboxSignature = sig;

            if (summaryEl) {
                const total = Number(data.unread_total || 0);
                summaryEl.textContent = total > 0 ? `${total} pesan belum dibaca` : 'Semua pesan sudah dibaca';
            }

            if (Array.isArray(data.conversations) && data.conversations.length > 0) {
                document.getElementById('inbox-empty-state')?.remove();
                controls?.classList.remove('hidden');
                chatList.querySelectorAll('.chat-row').forEach(el => el.remove());
                const html = data.conversations.map(renderConversationRow).join('');
                if (empty) {
                    empty.insertAdjacentHTML('beforebegin', html);
                } else {
                    chatList.insertAdjacentHTML('beforeend', html);
                }
                apply();
            }
        });

        search?.addEventListener('input', apply);
        filterBtns.forEach(b => b.addEventListener('click', function () { filter = b.dataset.filter; paintFilters(); apply(); }));
        paintFilters();
    });
</script>
@endpush
@extends('layouts.app')

@section('title', 'Keranjang Belanja - Jualin PCR')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header Keranjang Selaras Tema Oranye -->
    <div class="mb-6 bg-white rounded-2xl border border-orange-100 shadow-sm px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold bg-gradient-to-r from-orange-500 via-amber-500 to-orange-600 bg-clip-text text-transparent">
                Keranjang Belanja Anda
            </h1>
            <p class="text-xs text-gray-500 mt-0.5">
                Daftar barang pilihan yang siap kamu tinjau atau lanjutkan ke detail produk.
            </p>
        </div>

        @unless($carts->isEmpty())
            <span class="inline-flex items-center self-start sm:self-auto px-3.5 py-1.5 rounded-full bg-orange-50 border border-orange-200 text-xs font-bold text-orange-600">
                {{ $carts->count() }} Item
            </span>
        @endunless
    </div>

    @if(session('success'))
        <div class="mb-5 px-4 py-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-sm font-medium shadow-2xs">
            {{ session('success') }}
        </div>
    @endif

    @if($carts->isEmpty())
        <div class="bg-white border border-orange-100 rounded-2xl p-8 sm:p-10 text-center shadow-sm">
            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-orange-400 via-orange-500 to-orange-600 text-white flex items-center justify-center shadow-md">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
            <p class="text-gray-700 text-base font-semibold mb-1">Keranjang belanja Anda masih kosong.</p>
            <p class="text-xs text-gray-500 mb-5">Yuk, telusuri katalog dan tambahkan barang yang kamu butuhkan.</p>
            <a
                href="{{ route('mahasiswa.dashboard') }}"
                class="inline-block px-5 py-2.5 bg-gradient-to-r from-orange-400 via-orange-500 to-orange-600 hover:from-amber-400 hover:via-orange-500 hover:to-red-500 text-white text-sm font-semibold rounded-xl shadow-sm hover:shadow transition-all duration-300"
            >
                Cari Barang di Katalog
            </a>
        </div>
    @else
        <div class="space-y-4 mb-6">
            @foreach($carts as $cart)
                <!-- Kotak Pembungkus Produk -->
                <div class="bg-white border border-orange-100 rounded-2xl p-5 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 hover:border-orange-300 hover:shadow-md transition-all duration-300">

                    <!-- Informasi Barang (Foto & Detail) -->
                    <div class="flex items-center gap-4 min-w-0">
                        @if($cart->product->foto)
                            <img
                                src="{{ asset('storage/' . $cart->product->foto) }}"
                                alt="{{ $cart->product->nama_barang }}"
                                class="w-20 h-20 object-cover rounded-xl border border-orange-100 flex-shrink-0"
                            >
                        @else
                            <div class="w-20 h-20 bg-orange-50/70 border border-orange-100 rounded-xl flex items-center justify-center text-orange-400 text-xs font-semibold flex-shrink-0">
                                No Image
                            </div>
                        @endif

                        <div class="min-w-0">
                            <span class="inline-block px-2.5 py-0.5 bg-orange-50 border border-orange-100 text-orange-700 text-xs font-semibold rounded-full mb-1">
                                {{ $cart->product->category->nama_kategori ?? 'Kategori' }}
                            </span>
                            <h3 class="text-base font-bold text-gray-900 truncate">{{ $cart->product->nama_barang }}</h3>
                            <p class="text-sm font-extrabold text-orange-600">Rp {{ number_format($cart->product->harga, 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-500 mt-1">
                                Lokasi COD: <span class="font-semibold text-gray-700">{{ $cart->product->titik_lokasi }}</span>
                            </p>
                        </div>
                    </div>

                    <!-- Tombol Aksi (Didalam Kotak Produk) -->
                    <div class="flex items-center gap-2.5 w-full sm:w-auto justify-end border-t sm:border-t-0 pt-3 sm:pt-0 border-orange-100/80 flex-shrink-0">
                        <!-- Tombol Lihat Detail -->
                        <a
                            href="{{ route('mahasiswa.toko.show', $cart->product->id) }}"
                            class="px-4 py-2 bg-gradient-to-r from-orange-400 via-orange-500 to-orange-600 hover:from-amber-400 hover:via-orange-500 hover:to-red-500 text-white text-xs font-semibold rounded-xl shadow-xs hover:shadow transition-all text-center cursor-pointer"
                        >
                            Lihat Detail
                        </a>

                        <!-- Tombol Hapus -->
                        <form action="{{ route('mahasiswa.cart.destroy', $cart->id) }}" method="POST" class="inline-block m-0" onsubmit="return confirm('Hapus barang ini dari keranjang?')">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="px-4 py-2 bg-red-50 hover:bg-red-100 border border-red-200/70 text-red-600 text-xs font-semibold rounded-xl transition-colors cursor-pointer"
                            >
                                Hapus
                            </button>
                        </form>
                    </div>

                </div>
            @endforeach
        </div>

        <div class="flex justify-between items-center">
            <a
                href="{{ route('mahasiswa.dashboard') }}"
                class="px-5 py-2.5 bg-gradient-to-r from-orange-400 via-orange-500 to-orange-600 hover:from-amber-400 hover:via-orange-500 hover:to-red-500 text-white text-sm font-semibold rounded-xl shadow-sm hover:shadow transition-all duration-300"
            >
                &larr; Lanjut Belanja
            </a>
        </div>
    @endif
</div>
@endsection
@extends('layouts.app')

@section('title', $cow['name'] . ' | Sapi Murah Qurban Idul Adha')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        <nav aria-label="Jalur halaman" class="text-xs sm:text-sm mb-6 flex items-center gap-2" style="color: var(--ink-muted);">
            <a href="{{ route('home') }}" class="underline underline-offset-4 py-1">Beranda Katalog</a>
            <span aria-hidden="true">/</span>
            <span>{{ $cow['breed'] }}</span>
            <span aria-hidden="true">/</span>
            <span class="font-semibold" style="color: var(--ink);">{{ $cow['name'] }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            <div class="lg:col-span-6 space-y-4">
                <figure class="surface-card rounded-xl overflow-hidden">
                    <img
                        src="{{ asset($cow['image']) }}"
                        alt="Ilustrasi {{ $cow['name'] }}"
                        width="640"
                        height="480"
                        fetchpriority="high"
                        class="w-full h-auto block aspect-[4/3] object-cover"
                    >
                    <figcaption class="px-4 py-3 text-xs border-t flex justify-between gap-2" style="border-color: var(--border); color: var(--ink-muted);">
                        <span>Kode Kandang: {{ $cow['id'] }}</span>
                        <span>Status: {{ $cow['stock_status'] }} ({{ $cow['stock_count'] }} ekor)</span>
                    </figcaption>
                </figure>

                <div class="surface-alt rounded-xl p-4 sm:p-5 space-y-2">
                    <h2 class="font-sans font-bold text-sm">Keunggulan Paket Ini</h2>
                    <ul class="space-y-1.5 text-sm list-disc pl-5" style="color: var(--ink-muted);">
                        @foreach ($cow['highlights'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="lg:col-span-6 space-y-6">
                <div class="space-y-2">
                    <p class="text-xs font-bold uppercase tracking-wide" style="color: var(--accent);">
                        Kelas {{ $cow['category'] }} | Ras {{ $cow['breed'] }}
                    </p>
                    <h1 class="font-display font-bold text-3xl sm:text-4xl leading-tight">{{ $cow['name'] }}</h1>
                    <p class="text-base leading-relaxed" style="color: var(--ink-muted);">{{ $cow['summary'] }}</p>
                </div>

                <div class="surface-card rounded-xl p-5 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="block text-xs" style="color: var(--ink-muted);">Harga per Ekor</span>
                        <span class="text-3xl font-bold tabular-nums" style="color: var(--accent);">
                            Rp {{ number_format($cow['price'], 0, ',', '.') }}
                        </span>
                        <span class="block text-xs mt-1 tabular-nums" style="color: var(--ink-muted);">
                            Patungan 7 orang: sekitar Rp {{ number_format((int) ceil($cow['price'] / 7), 0, ',', '.') }} per peserta
                        </span>
                    </div>
                    <button type="button" data-add-cattle="{{ $cow['id'] }}" class="btn-primary px-6 py-3.5 rounded font-bold text-sm tap-target">
                        Tambah ke Daftar Qurban
                    </button>
                </div>

                <div class="surface-card rounded-xl overflow-hidden">
                    <h2 class="px-5 py-3.5 font-sans font-bold text-sm border-b" style="background-color: var(--surface-alt); border-color: var(--border);">
                        Spesifikasi Fisik &amp; Syarat Qurban
                    </h2>
                    <dl class="divide-y text-sm" style="border-color: var(--border);">
                        <div class="px-5 py-3 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt style="color: var(--ink-muted);">Rentang Bobot Hidup</dt>
                            <dd class="sm:col-span-2 font-semibold tabular-nums">{{ $cow['weight_min'] }} - {{ $cow['weight_max'] }} kg</dd>
                        </div>
                        <div class="px-5 py-3 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt style="color: var(--ink-muted);">Umur &amp; Gigi (Poel)</dt>
                            <dd class="sm:col-span-2 font-semibold">{{ $cow['age_months'] }} bulan ({{ $cow['poel_status'] }})</dd>
                        </div>
                        <div class="px-5 py-3 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt style="color: var(--ink-muted);">Estimasi Daging &amp; Tulang</dt>
                            <dd class="sm:col-span-2 font-semibold">{{ $cow['carcass_estimate_kg'] }}</dd>
                        </div>
                        <div class="px-5 py-3 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt style="color: var(--ink-muted);">Ciri Bulu &amp; Fisik</dt>
                            <dd class="sm:col-span-2">{{ $cow['coat_color'] }}</dd>
                        </div>
                        <div class="px-5 py-3 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt style="color: var(--ink-muted);">Asal Kandang</dt>
                            <dd class="sm:col-span-2">{{ $cow['origin'] }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <section class="mt-14 pt-10 border-t" style="border-color: var(--border);">
            <h2 class="font-display font-bold text-2xl mb-6">Pilihan Bobot Terdekat Lainnya</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($alternatives as $alt)
                    <article class="surface-card rounded-xl p-4 flex flex-col justify-between gap-4">
                        <div class="space-y-2">
                            <span class="text-xs font-semibold" style="color: var(--ink-muted);">{{ $alt['breed'] }} | {{ $alt['weight_min'] }}-{{ $alt['weight_max'] }} kg</span>
                            <h3 class="font-display font-bold text-lg">{{ $alt['name'] }}</h3>
                            <p class="text-sm font-bold tabular-nums" style="color: var(--accent);">
                                Rp {{ number_format($alt['price'], 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('cattle.show', $alt['slug']) }}" class="btn-outline flex-1 py-2 px-3 rounded text-xs font-semibold text-center tap-target inline-flex items-center justify-center">
                                Lihat Detail
                            </a>
                            <button type="button" data-add-cattle="{{ $alt['id'] }}" class="btn-primary flex-1 py-2 px-3 rounded text-xs font-semibold tap-target">
                                Pilih
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
@endsection

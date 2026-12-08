@extends('layouts.app')

@section('title', 'Sapi Murah | Online Shop Sapi Qurban Idul Adha Harga Kandang')

@section('content')
    @php
        $featuredCow = $allCattle->firstWhere('featured', true);
    @endphp

    <!-- Hero: Asymmetric Editorial Split -->
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-10 sm:pt-12 sm:pb-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            <div class="lg:col-span-7 space-y-5">
                <p class="text-sm font-semibold tracking-wide" style="color: var(--accent);">
                    Penjualan Hewan Qurban Idul Adha (Katalog Statis Kandang)
                </p>

                <h1 class="font-display font-bold text-3xl sm:text-4xl lg:text-5xl leading-tight tracking-tight">
                    Sapi Qurban Sehat, Harga Kandang untuk Idul Adha
                </h1>

                <p class="text-base sm:text-lg max-w-2xl leading-relaxed" style="color: var(--ink-muted);">
                    Pilih langsung jenis sapi Bali, Madura, PO Ongole, Pegon, Simental, hingga Limousin sesuai bobot hidup dan anggaran keluarga atau panitia masjid. Termasuk perawatan kandang hingga jadwal antar H-3 sampai H-1.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="#katalog" class="btn-primary px-5 py-3 rounded font-semibold text-sm sm:text-base tap-target inline-flex items-center justify-center">
                        Lihat Katalog Sapi
                    </a>
                    <a href="#patungan" class="btn-outline px-5 py-3 rounded font-semibold text-sm sm:text-base tap-target inline-flex items-center justify-center">
                        Hitung Patungan 7 Orang
                    </a>
                    <a href="{{ route('syarat-qurban') }}" class="px-3 py-3 text-sm font-semibold underline underline-offset-4 tap-target inline-flex items-center">
                        Cek Syarat Sah Qurban
                    </a>
                </div>

                <!-- Compact Hero Quick Finder -->
                <form id="hero-quick-finder" class="surface-alt rounded-lg p-4 mt-4 grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                    <div class="sm:col-span-5">
                        <label for="quick-budget" class="block text-xs font-semibold mb-1">Kelas Bobot Sapi</label>
                        <select id="quick-budget" class="w-full rounded px-3 py-2.5 text-sm border tap-target" style="background-color: var(--surface); border-color: var(--border); color: var(--ink);">
                            <option value="semua">Semua kelas bobot (235 - 700 kg)</option>
                            <option value="ringan">Ekonomis (235 - 300 kg, mulai Rp 17,5 jt)</option>
                            <option value="menengah">Menengah &amp; Panitia (310 - 450 kg)</option>
                            <option value="jumbo">Jumbo &amp; Super (410 - 700 kg)</option>
                        </select>
                    </div>
                    <div class="sm:col-span-4">
                        <label for="quick-mode" class="block text-xs font-semibold mb-1">Skema Qurban</label>
                        <select id="quick-mode" class="w-full rounded px-3 py-2.5 text-sm border tap-target" style="background-color: var(--surface); border-color: var(--border); color: var(--ink);">
                            <option value="sendiri">1 Keluarga / Mandiri</option>
                            <option value="patungan">Patungan 7 Orang</option>
                        </select>
                    </div>
                    <div class="sm:col-span-3">
                        <button type="submit" class="btn-accent w-full px-4 py-2.5 rounded font-bold text-sm tap-target">
                            Saring Sapi
                        </button>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-5">
                <figure class="surface-card rounded-xl overflow-hidden">
                    <img
                        src="{{ asset('images/sapi/hero-kandang.svg') }}"
                        alt="Ilustrasi sapi Limousin dan Peranakan Ongole di kandang pagi hari"
                        width="960"
                        height="640"
                        fetchpriority="high"
                        class="w-full h-auto block aspect-[3/2] object-cover"
                    >
                    <figcaption class="px-4 py-3 text-xs border-t flex items-center justify-between gap-2" style="border-color: var(--border); color: var(--ink-muted);">
                        <span>Ilustrasi katalog kandang Sapi Murah</span>
                        <span class="font-semibold">Bebas ongkir Jabodetabek</span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    <!-- Order Receipt Summary (hidden until order submitted, or visible via session flash) -->
    @php
        $flashReceipt = session('order_receipt');
    @endphp
    <section id="receipt-container" class="{{ $flashReceipt ? '' : 'hidden' }} max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mb-10" aria-live="polite">
        <div class="rounded-xl p-5 sm:p-6 border" style="background-color: var(--success-bg); border-color: var(--success-border); color: var(--ink);">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b pb-3 mb-4" style="border-color: var(--success-border);">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider" style="color: var(--success);">Ringkasan Pesanan Siap Dikirim</p>
                    <h2 class="font-display font-bold text-2xl">
                        Kode Referensi: <span data-receipt-ref>{{ $flashReceipt['reference'] ?? '' }}</span>
                    </h2>
                </div>
                <a data-receipt-wa href="{{ $flashReceipt['whatsapp_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="btn-primary px-4 py-2.5 rounded font-semibold text-sm tap-target inline-flex items-center">
                    Kirim ke WhatsApp Admin
                </a>
            </div>
            <p class="text-sm mb-3" style="color: var(--ink-muted);" data-receipt-meta>
                @if ($flashReceipt)
                    {{ $flashReceipt['customer_name'] }} ({{ $flashReceipt['customer_phone'] }}) | {{ $flashReceipt['delivery_slot'] }} | {{ $flashReceipt['delivery_zone'] }}
                @endif
            </p>
            <ul class="space-y-1 mb-3" data-receipt-items>
                @if ($flashReceipt)
                    @foreach ($flashReceipt['items'] as $item)
                        <li class="flex justify-between gap-2 text-sm py-1 border-b" style="border-color: var(--border);">
                            <span>{{ $item['name'] }} ({{ $item['weight_range'] }}) x {{ $item['qty'] }}</span>
                            <span class="tabular-nums font-semibold">Rp {{ number_format($item['line_total'], 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                @endif
            </ul>
            <div class="flex justify-between items-center text-base font-bold pt-1">
                <span>Estimasi Total</span>
                <span class="tabular-nums" style="color: var(--accent);" data-receipt-total>
                    Rp {{ isset($flashReceipt['grand_total']) ? number_format($flashReceipt['grand_total'], 0, ',', '.') : '0' }}
                </span>
            </div>
        </div>
    </section>

    <!-- Catalog Section -->
    <section id="katalog" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 border-t" style="border-color: var(--border);">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
            <div>
                <h2 class="font-display font-bold text-2xl sm:text-3xl">Katalog Sapi Qurban</h2>
                <p class="text-sm sm:text-base mt-1" style="color: var(--ink-muted);">
                    Semua sapi sudah memenuhi syarat umur minimal 2 tahun (poel) dan pemeriksaan fisik kandang.
                </p>
            </div>
            <p id="catalog-count" class="text-sm font-semibold tabular-nums" style="color: var(--ink-muted);">
                {{ $allCattle->count() }} ekor ditampilkan
            </p>
        </div>

        <!-- Filter & Search Controls -->
        <div class="surface-alt rounded-xl p-4 mb-8 space-y-4">
            <div class="flex flex-wrap gap-2" role="group" aria-label="Filter jenis sapi">
                <button type="button" data-breed-filter="Semua" aria-pressed="true" class="btn-primary px-3.5 py-2 rounded text-sm font-semibold tap-target">
                    Semua Jenis
                </button>
                @foreach ($breeds as $breed)
                    <button type="button" data-breed-filter="{{ $breed }}" aria-pressed="false" class="btn-outline px-3.5 py-2 rounded text-sm font-medium tap-target">
                        {{ $breed }}
                    </button>
                @endforeach
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-5">
                    <label for="catalog-search" class="block text-xs font-semibold mb-1">Cari Nama atau Karakter Sapi</label>
                    <input id="catalog-search" type="search" placeholder="Contoh: Limousin, PO, panitia, hemat..." class="w-full rounded px-3 py-2.5 text-sm border tap-target" style="background-color: var(--surface); border-color: var(--border); color: var(--ink);">
                </div>

                <div class="md:col-span-4">
                    <label for="catalog-weight-filter" class="block text-xs font-semibold mb-1">Rentang Bobot Hidup</label>
                    <select id="catalog-weight-filter" class="w-full rounded px-3 py-2.5 text-sm border tap-target" style="background-color: var(--surface); border-color: var(--border); color: var(--ink);">
                        <option value="semua">Semua bobot (235 - 700 kg)</option>
                        <option value="ringan">235 - 300 kg (Ekonomis)</option>
                        <option value="menengah">310 - 450 kg (Menengah &amp; Panitia)</option>
                        <option value="jumbo">410 - 700 kg (Jumbo &amp; Super)</option>
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label for="catalog-sort" class="block text-xs font-semibold mb-1">Urutkan</label>
                    <select id="catalog-sort" class="w-full rounded px-3 py-2.5 text-sm border tap-target" style="background-color: var(--surface); border-color: var(--border); color: var(--ink);">
                        <option value="rekomendasi">Urutan Kandang</option>
                        <option value="termurah">Harga Terendah</option>
                        <option value="termahal">Harga Tertinggi</option>
                        <option value="terberat">Bobot Terberat</option>
                        <option value="terkecil">Bobot Paling Ringan</option>
                    </select>
                </div>
            </div>

            <p id="catalog-status" class="hidden text-xs font-semibold" style="color: var(--accent);" aria-live="polite"></p>
        </div>

        <!-- Featured Spotlight Card (Varied Composition vs Regular Grid) -->
        @if ($featuredCow)
            <article class="surface-card rounded-xl overflow-hidden mb-8 grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-span-5" style="background-color: var(--surface-alt);">
                    <img
                        src="{{ asset($featuredCow['image']) }}"
                        alt="Ilustrasi {{ $featuredCow['name'] }}"
                        width="640"
                        height="480"
                        loading="lazy"
                        class="w-full h-full object-cover aspect-[4/3]"
                    >
                </div>
                <div class="lg:col-span-7 p-5 sm:p-7 flex flex-col justify-between gap-4">
                    <div class="space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="px-2.5 py-1 rounded text-xs font-bold" style="background-color: var(--accent); color: var(--accent-ink);">
                                Pilihan Utama Panitia Masjid
                            </span>
                            <span class="text-xs font-semibold" style="color: var(--ink-muted);">
                                Kode {{ $featuredCow['id'] }} | Stok: {{ $featuredCow['stock_count'] }} ekor
                            </span>
                        </div>

                        <h3 class="font-display font-bold text-2xl sm:text-3xl">{{ $featuredCow['name'] }}</h3>
                        <p class="text-sm sm:text-base" style="color: var(--ink-muted);">{{ $featuredCow['summary'] }}</p>

                        <dl class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-2 text-sm">
                            <div class="surface-alt rounded p-2.5">
                                <dt class="text-xs" style="color: var(--ink-muted);">Bobot Hidup</dt>
                                <dd class="font-bold tabular-nums">{{ $featuredCow['weight_min'] }}-{{ $featuredCow['weight_max'] }} kg</dd>
                            </div>
                            <div class="surface-alt rounded p-2.5">
                                <dt class="text-xs" style="color: var(--ink-muted);">Status Umur</dt>
                                <dd class="font-bold">{{ $featuredCow['age_months'] }} bln (Poel)</dd>
                            </div>
                            <div class="surface-alt rounded p-2.5 col-span-2 sm:col-span-1">
                                <dt class="text-xs" style="color: var(--ink-muted);">Patungan 7 Orang</dt>
                                <dd class="font-bold tabular-nums">Rp {{ number_format((int) ceil($featuredCow['price'] / 7), 0, ',', '.') }}/org</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 pt-3 border-t" style="border-color: var(--border);">
                        <div>
                            <p class="text-xs" style="color: var(--ink-muted);">Harga per ekor</p>
                            <p class="text-2xl font-bold tabular-nums" style="color: var(--accent);">
                                Rp {{ number_format($featuredCow['price'], 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-2.5">
                            <a href="{{ route('cattle.show', $featuredCow['slug']) }}" class="btn-outline px-4 py-2.5 rounded text-sm font-semibold tap-target inline-flex items-center">
                                Detail &amp; Spesifikasi
                            </a>
                            <button type="button" data-add-cattle="{{ $featuredCow['id'] }}" class="btn-primary px-5 py-2.5 rounded text-sm font-semibold tap-target">
                                Pilih Sapi Ini
                            </button>
                        </div>
                    </div>
                </div>
            </article>
        @endif

        <!-- Responsive 1 / 2 / 3 Column Catalog Grid -->
        <div id="catalog-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($allCattle as $index => $cow)
                <article
                    data-cattle-card
                    data-order="{{ $index }}"
                    data-breed="{{ $cow['breed'] }}"
                    data-price="{{ $cow['price'] }}"
                    data-weight-min="{{ $cow['weight_min'] }}"
                    data-weight-max="{{ $cow['weight_max'] }}"
                    data-search="{{ strtolower($cow['name'] . ' ' . $cow['breed'] . ' ' . $cow['category'] . ' ' . $cow['summary']) }}"
                    class="surface-card rounded-xl overflow-hidden flex flex-col justify-between"
                >
                    <div>
                        <div style="background-color: var(--surface-alt);">
                            <img
                                src="{{ asset($cow['image']) }}"
                                alt="Ilustrasi {{ $cow['name'] }}"
                                width="640"
                                height="480"
                                loading="lazy"
                                class="w-full h-auto block aspect-[4/3] object-cover"
                            >
                        </div>

                        <div class="p-4 sm:p-5 space-y-3">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="font-bold px-2 py-0.5 rounded" style="background-color: var(--surface-alt); color: var(--ink);">
                                    {{ $cow['breed'] }} | {{ $cow['category'] }}
                                </span>
                                <span class="font-semibold" style="color: var(--ink-muted);">
                                    {{ $cow['stock_status'] }} ({{ $cow['stock_count'] }})
                                </span>
                            </div>

                            <h3 class="font-display font-bold text-xl leading-snug">
                                <a href="{{ route('cattle.show', $cow['slug']) }}" class="hover:underline">
                                    {{ $cow['name'] }}
                                </a>
                            </h3>

                            <p class="text-sm leading-relaxed" style="color: var(--ink-muted);">
                                {{ $cow['summary'] }}
                            </p>

                            <div class="grid grid-cols-2 gap-2 text-xs pt-1">
                                <div class="surface-alt rounded p-2">
                                    <span class="block" style="color: var(--ink-muted);">Bobot Hidup</span>
                                    <strong class="tabular-nums text-sm">{{ $cow['weight_min'] }}-{{ $cow['weight_max'] }} kg</strong>
                                </div>
                                <div class="surface-alt rounded p-2">
                                    <span class="block" style="color: var(--ink-muted);">Patungan 7 Org</span>
                                    <strong class="tabular-nums text-sm">Rp {{ number_format((int) ceil($cow['price'] / 7), 0, ',', '.') }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="px-4 sm:px-5 pb-4 sm:pb-5 pt-3 border-t flex items-center justify-between gap-3" style="border-color: var(--border);">
                        <div>
                            <span class="block text-xs" style="color: var(--ink-muted);">Harga Kandang</span>
                            <span class="text-lg font-bold tabular-nums" style="color: var(--accent);">
                                Rp {{ number_format($cow['price'], 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('cattle.show', $cow['slug']) }}" class="btn-outline px-3 py-2 rounded text-xs font-semibold tap-target inline-flex items-center">
                                Detail
                            </a>
                            <button type="button" data-add-cattle="{{ $cow['id'] }}" class="btn-primary px-3.5 py-2 rounded text-xs font-semibold tap-target">
                                Pilih
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <!-- Explicit Empty State (R-27) -->
        <div id="catalog-empty" class="hidden surface-alt rounded-xl p-8 text-center space-y-3 mt-4">
            <h3 class="font-display font-bold text-xl">Tidak ada sapi yang cocok dengan filter ini</h3>
            <p class="text-sm max-w-md mx-auto" style="color: var(--ink-muted);">
                Coba ubah kata kunci pencarian atau perluas rentang bobot agar seluruh pilihan sapi kandang tampil kembali.
            </p>
            <button type="button" data-reset-filters class="btn-primary px-4 py-2.5 rounded text-sm font-semibold tap-target">
                Reset Filter Katalog
            </button>
        </div>
    </section>

    <!-- Band 3: Patungan 7 Orang Calculator (High-Contrast Dark Ranch Band) -->
    <section id="patungan" class="py-12 sm:py-16 mt-6" style="background-color: var(--brand); color: var(--brand-ink);">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-5 space-y-4">
                <h2 class="font-display font-bold text-2xl sm:text-3xl leading-tight">
                    Kalkulator Patungan Qurban (1 sampai 7 Orang)
                </h2>
                <p class="text-sm sm:text-base leading-relaxed opacity-90">
                    Dalam tuntunan syariat, satu ekor sapi sah digunakan untuk qurban hingga 7 orang pekurban (shahibul qurban). Simulasikan iuran per peserta beserta biaya operasional pemotongan panitia di sini.
                </p>
                <p class="text-xs opacity-80">
                    Catatan: Biaya pemotongan/operasional panitia bersifat opsional (isi 0 bila penyembelihan ditangani panitia masjid secara swadaya).
                </p>
            </div>

            <div class="lg:col-span-7 rounded-xl p-5 sm:p-7 space-y-5" style="background-color: var(--surface); color: var(--ink); border: 1px solid var(--border);">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="patungan-cattle" class="block text-sm font-semibold mb-1.5">Pilih Jenis Sapi</label>
                        <select id="patungan-cattle" class="w-full rounded px-3 py-2.5 text-sm border tap-target" style="background-color: var(--bg); border-color: var(--border); color: var(--ink);">
                            @foreach ($allCattle as $cow)
                                <option value="{{ $cow['id'] }}" @selected($cow['id'] === 'SM-PO-320')>
                                    {{ $cow['name'] }} ({{ $cow['weight_min'] }}-{{ $cow['weight_max'] }} kg) - Rp {{ number_format($cow['price'], 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="patungan-operational" class="block text-sm font-semibold mb-1.5">Biaya Operasional Panitia (Rp)</label>
                        <input id="patungan-operational" type="number" min="0" step="50000" value="0" class="w-full rounded px-3 py-2.5 text-sm border tabular-nums tap-target" style="background-color: var(--bg); border-color: var(--border); color: var(--ink);">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="patungan-people" class="text-sm font-semibold">Jumlah Peserta Patungan</label>
                        <span id="patungan-people-value" class="text-sm font-bold tabular-nums" style="color: var(--accent);">7 orang</span>
                    </div>
                    <input id="patungan-people" type="range" min="1" max="7" value="7" class="w-full h-3 rounded-lg accent-amber-700 tap-target">
                    <div class="flex justify-between text-xs mt-1" style="color: var(--ink-muted);">
                        <span>1 orang</span>
                        <span>4 orang</span>
                        <span>7 orang (maksimal)</span>
                    </div>
                </div>

                <div class="surface-alt rounded-lg p-4 grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
                    <div>
                        <span class="block text-xs" style="color: var(--ink-muted);">Iuran per Peserta</span>
                        <strong id="patungan-per-person" class="text-2xl font-bold tabular-nums" style="color: var(--accent);">Rp 0</strong>
                    </div>
                    <div>
                        <span class="block text-xs" style="color: var(--ink-muted);">Total 1 Ekor + Ops</span>
                        <strong id="patungan-total" class="text-base font-bold tabular-nums">Rp 0</strong>
                    </div>
                    <div>
                        <span class="block text-xs" style="color: var(--ink-muted);">Estimasi Daging &amp; Tulang</span>
                        <strong id="patungan-carcass" class="text-base font-bold">-</strong>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <a href="{{ route('syarat-qurban') }}" class="text-sm font-semibold underline underline-offset-4 py-2 tap-target inline-flex items-center">
                        Baca aturan pembagian 7 nama
                    </a>
                    <button id="patungan-add-btn" type="button" class="btn-accent px-5 py-3 rounded font-bold text-sm tap-target">
                        Masukkan Sapi ke Daftar Qurban
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Band 4: Delivery Zones Table & Sharia Checks -->
    <section id="jadwal" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 space-y-4">
                <h2 class="font-display font-bold text-2xl sm:text-3xl">Zona Pengantaran &amp; Jadwal Kirim</h2>
                <p class="text-sm sm:text-base" style="color: var(--ink-muted);">
                    Armada kandang mengantar sapi hidup sampai lokasi penurunan (masjid atau rumah) pada jadwal yang dipilih agar panitia tidak perlu menyediakan pakan jauh hari sebelumnya.
                </p>

                <div class="surface-card rounded-xl overflow-x-auto">
                    <table class="w-full text-left text-sm border-collapse">
                        <thead>
                            <tr class="border-b" style="background-color: var(--surface-alt); border-color: var(--border);">
                                <th class="px-4 py-3 font-bold">Wilayah Tujuan</th>
                                <th class="px-4 py-3 font-bold">Ongkos Kirim</th>
                                <th class="px-4 py-3 font-bold">Gelombang Antar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($deliveryZones as $zone)
                                <tr class="border-b last:border-b-0" style="border-color: var(--border);">
                                    <td class="px-4 py-3 font-medium">{{ $zone['zone'] }}</td>
                                    <td class="px-4 py-3 tabular-nums font-semibold" style="color: {{ $zone['fee'] === 0 ? 'var(--accent)' : 'var(--ink)' }};">
                                        {{ $zone['fee_label'] }}
                                    </td>
                                    <td class="px-4 py-3" style="color: var(--ink-muted);">{{ $zone['schedule'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="lg:col-span-5 space-y-4">
                <h2 class="font-display font-bold text-2xl">Standar Kelayakan Qurban</h2>
                <ul class="space-y-3">
                    @foreach ($shariaChecks as $check)
                        <li class="surface-card rounded-lg p-4 space-y-1">
                            <h3 class="font-bold text-sm">{{ $check['title'] }}</h3>
                            <p class="text-xs sm:text-sm leading-relaxed" style="color: var(--ink-muted);">{{ $check['detail'] }}</p>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('syarat-qurban') }}" class="btn-outline w-full py-2.5 px-4 rounded font-semibold text-sm tap-target inline-flex items-center justify-center">
                    Lihat Panduan Lengkap Syarat Qurban
                </a>
            </div>
        </div>
    </section>

    <!-- Band 5: Product-Specific Qurban FAQ -->
    <section id="faq" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 border-t" style="border-color: var(--border);">
        <h2 class="font-display font-bold text-2xl sm:text-3xl mb-6">Pertanyaan Umum Seputar Pembelian Sapi Qurban</h2>
        <div class="space-y-3">
            @foreach ($faqs as $faq)
                <details class="surface-card rounded-lg group">
                    <summary class="px-5 py-4 font-semibold text-sm sm:text-base flex items-center justify-between gap-4 tap-target list-none">
                        <span>{{ $faq['q'] }}</span>
                        <span class="text-xs font-bold shrink-0" style="color: var(--accent);">Lihat jawaban</span>
                    </summary>
                    <div class="px-5 pb-4 pt-1 text-sm leading-relaxed border-t" style="border-color: var(--border); color: var(--ink-muted);">
                        {{ $faq['a'] }}
                    </div>
                </details>
            @endforeach
        </div>
    </section>
@endsection

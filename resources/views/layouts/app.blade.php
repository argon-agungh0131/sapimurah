<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sapi Murah | Katalog Sapi Qurban Idul Adha')</title>
    <meta name="description" content="@yield('meta_description', 'Katalog sapi qurban Idul Adha langsung dari kandang: Sapi Bali, Madura, PO Ongole, Pegon, Simental, Limousin, dan Brahman dengan kalkulator patungan 7 orang.')">

    <script>
        (function () {
            try {
                if (localStorage.getItem('sapi_murah_theme') === 'dark') {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 btn-accent px-4 py-2 rounded font-semibold">
        Lewati ke konten utama
    </a>

    <header class="sticky top-0 z-30 border-b" style="background-color: var(--bg); border-color: var(--border);">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 tap-target py-1">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded font-display font-bold text-base shrink-0" style="background-color: var(--brand); color: var(--brand-ink);" aria-hidden="true">SM</span>
                <span class="flex flex-col leading-tight">
                    <span class="font-display font-bold text-lg tracking-tight">Sapi Murah</span>
                    <span class="text-xs" style="color: var(--ink-muted);">Katalog Qurban Idul Adha</span>
                </span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-1">
                <a href="{{ route('home') }}#katalog" class="px-3 py-2 rounded text-sm font-medium tap-target inline-flex items-center hover:underline">Katalog Sapi</a>
                <a href="{{ route('home') }}#patungan" class="px-3 py-2 rounded text-sm font-medium tap-target inline-flex items-center hover:underline">Kalkulator Patungan</a>
                <a href="{{ route('home') }}#jadwal" class="px-3 py-2 rounded text-sm font-medium tap-target inline-flex items-center hover:underline">Jadwal Antar</a>
                <a href="{{ route('syarat-qurban') }}" class="px-3 py-2 rounded text-sm font-medium tap-target inline-flex items-center hover:underline">Syarat Qurban</a>
            </nav>

            <div class="flex items-center gap-2">
                <button id="theme-toggle" type="button" class="btn-outline px-3 py-2 rounded text-xs sm:text-sm font-medium tap-target" aria-pressed="false">
                    <span data-theme-label>Mode Malam</span>
                </button>

                <button type="button" data-open-cart class="btn-primary px-3.5 py-2 rounded text-xs sm:text-sm font-semibold tap-target inline-flex items-center gap-2">
                    <span>Daftar Qurban</span>
                    <span data-cart-count class="tabular-nums inline-flex items-center justify-center min-w-[1.5rem] h-6 px-1.5 rounded text-xs font-bold" style="background-color: var(--accent); color: var(--accent-ink);">0</span>
                </button>

                <button id="mobile-menu-btn" type="button" class="md:hidden btn-outline px-3 py-2 rounded text-sm font-semibold tap-target" aria-expanded="false" aria-controls="mobile-menu">
                    Menu
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden border-t px-4 py-4" style="background-color: var(--surface); border-color: var(--border);">
            <div class="flex items-center justify-between mb-3">
                <span class="font-semibold text-sm">Navigasi Halaman</span>
                <button id="mobile-menu-close" type="button" class="btn-outline px-3 py-2 rounded text-sm font-medium tap-target">
                    Tutup
                </button>
            </div>
            <nav aria-label="Navigasi seluler" class="flex flex-col gap-1">
                <a href="{{ route('home') }}#katalog" class="px-3 py-2.5 rounded text-sm font-medium tap-target flex items-center">Katalog Sapi</a>
                <a href="{{ route('home') }}#patungan" class="px-3 py-2.5 rounded text-sm font-medium tap-target flex items-center">Kalkulator Patungan 7 Orang</a>
                <a href="{{ route('home') }}#jadwal" class="px-3 py-2.5 rounded text-sm font-medium tap-target flex items-center">Jadwal Antar &amp; Zona</a>
                <a href="{{ route('syarat-qurban') }}" class="px-3 py-2.5 rounded text-sm font-medium tap-target flex items-center">Syarat Sah Qurban &amp; Ketentuan</a>
            </nav>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        @php
            $flashReceipt = session('order_receipt');
        @endphp
        <section id="receipt-container" class="{{ $flashReceipt ? '' : 'hidden' }} max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-6" aria-live="polite">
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

        @yield('content')
    </main>

    <footer class="border-t mt-16" style="background-color: var(--surface-alt); border-color: var(--border);">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 md:grid-cols-12 gap-8">
            <div class="md:col-span-6 space-y-2.5">
                <p class="font-display font-bold text-xl">Sapi Murah</p>
                <p class="text-sm max-w-md" style="color: var(--ink-muted);">
                    Katalog statis penjualan sapi qurban Idul Adha langsung dari kandang mitra. Harga transparan berdasarkan bobot hidup, lengkap dengan simulasi patungan maksimal 7 pekurban.
                </p>
                <p class="text-xs" style="color: var(--ink-muted);">
                    Kandang: {{ config('qurban.store.kandang_location') }} | Layanan: {{ config('qurban.store.operational_hours') }}
                </p>
                <p class="text-xs" style="color: var(--ink-muted);">
                    Kontak: {{ config('qurban.store.whatsapp_display') }} | Email: <a href="mailto:{{ config('qurban.store.email') }}" class="underline">{{ config('qurban.store.email') }}</a>
                </p>
            </div>

            <div class="md:col-span-3 space-y-2">
                <h2 class="font-sans font-bold text-sm">Navigasi Katalog</h2>
                <ul class="space-y-1.5 text-sm">
                    <li><a href="{{ route('home') }}#katalog" class="underline-offset-4 hover:underline inline-block py-1">Daftar Sapi Qurban</a></li>
                    <li><a href="{{ route('home') }}#patungan" class="underline-offset-4 hover:underline inline-block py-1">Kalkulator Patungan</a></li>
                    <li><a href="{{ route('home') }}#jadwal" class="underline-offset-4 hover:underline inline-block py-1">Jadwal Pengantaran</a></li>
                    <li><a href="{{ route('home') }}#faq" class="underline-offset-4 hover:underline inline-block py-1">Pertanyaan Umum</a></li>
                </ul>
            </div>

            <div class="md:col-span-3 space-y-2">
                <h2 class="font-sans font-bold text-sm">Panduan &amp; Ketentuan</h2>
                <ul class="space-y-1.5 text-sm">
                    <li><a href="{{ route('syarat-qurban') }}" class="underline-offset-4 hover:underline inline-block py-1">Syarat Sah Qurban Sapi</a></li>
                    <li><a href="{{ route('syarat-qurban') }}#ketentuan" class="underline-offset-4 hover:underline inline-block py-1">Ketentuan Pemesanan &amp; Privasi</a></li>
                    <li>
                        <button type="button" data-open-cart class="underline underline-offset-4 text-left py-1">
                            Buka Ringkasan Daftar Qurban
                        </button>
                    </li>
                </ul>
            </div>
        </div>
        <div class="border-t py-4 px-4 sm:px-6 lg:px-8 text-xs text-center" style="border-color: var(--border); color: var(--ink-muted);">
            Sapi Murah (Mode Katalog Statis Laravel 13 tanpa database) | Dibuat untuk perencanaan pemesanan qurban Idul Adha.
        </div>
    </footer>

    <!-- Accessible Cart & Checkout Drawer -->
    <div id="cart-drawer" class="hidden fixed inset-0 z-50 flex justify-end" style="background-color: rgba(17, 24, 19, 0.65);" role="dialog" aria-modal="true" aria-labelledby="cart-drawer-title">
        <div class="w-full max-w-lg h-full overflow-y-auto p-5 sm:p-6 flex flex-col gap-5" style="background-color: var(--surface); color: var(--ink);">
            <div class="flex items-center justify-between gap-3 border-b pb-4" style="border-color: var(--border);">
                <div>
                    <h2 id="cart-drawer-title" class="font-display font-bold text-xl">Daftar Qurban &amp; Checkout</h2>
                    <p class="text-xs" style="color: var(--ink-muted);">Buat nota ringkasan pesanan untuk dikirim ke admin kandang.</p>
                </div>
                <button id="cart-close-btn" type="button" class="btn-outline px-3 py-2 rounded text-sm font-semibold tap-target" aria-label="Tutup daftar qurban">
                    Tutup
                </button>
            </div>

            <div id="cart-empty-state" class="surface-alt rounded-lg p-6 text-center space-y-3">
                <p class="font-semibold text-base">Daftar qurban masih kosong.</p>
                <p class="text-sm" style="color: var(--ink-muted);">
                    Pilih sapi dari katalog sesuai anggaran atau gunakan kalkulator patungan 7 orang untuk memulai ringkasan pesanan.
                </p>
                <a id="cart-browse-btn" href="{{ route('home') }}#katalog" class="btn-primary inline-flex items-center justify-center px-4 py-2.5 rounded text-sm font-semibold tap-target">
                    Lihat Katalog Sapi
                </a>
            </div>

            <div id="cart-items-list" class="flex flex-col gap-3"></div>

            <div id="cart-summary-box" class="hidden surface-alt rounded-lg p-4 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span style="color: var(--ink-muted);">Subtotal Hewan</span>
                    <span id="cart-subtotal" class="tabular-nums font-semibold">Rp 0</span>
                </div>
                <div class="flex justify-between">
                    <span style="color: var(--ink-muted);">Biaya Antar Zona</span>
                    <span id="cart-shipping" class="tabular-nums font-semibold">Gratis</span>
                </div>
                <div class="flex justify-between border-t pt-2 text-base font-bold" style="border-color: var(--border);">
                    <span>Estimasi Total</span>
                    <span id="cart-grand-total" class="tabular-nums" style="color: var(--accent);">Rp 0</span>
                </div>
            </div>

            <div id="checkout-error-banner" class="hidden rounded-lg p-3.5 text-sm border" style="background-color: var(--danger-bg); color: var(--danger); border-color: var(--danger-border);" role="alert"></div>

            <form id="checkout-form" action="{{ route('order.preview') }}" method="POST" class="hidden flex flex-col gap-3.5">
                @csrf
                <div>
                    <label for="checkout-name" class="block text-sm font-semibold mb-1">Nama Pemesan / Ketua Panitia</label>
                    <input id="checkout-name" name="customer_name" type="text" required placeholder="Contoh: Ahmad Fauzi" class="w-full rounded px-3 py-2.5 text-sm border tap-target" style="background-color: var(--bg); border-color: var(--border); color: var(--ink);">
                </div>

                <div>
                    <label for="checkout-phone" class="block text-sm font-semibold mb-1">Nomor WhatsApp Aktif</label>
                    <input id="checkout-phone" name="customer_phone" type="tel" required placeholder="0812xxxxxxxx" class="w-full rounded px-3 py-2.5 text-sm border tap-target" style="background-color: var(--bg); border-color: var(--border); color: var(--ink);">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="checkout-zone" class="block text-sm font-semibold mb-1">Zona Pengantaran</label>
                        <select id="checkout-zone" name="delivery_zone" required class="w-full rounded px-3 py-2.5 text-sm border tap-target" style="background-color: var(--bg); border-color: var(--border); color: var(--ink);">
                            @foreach (config('qurban.delivery_zones', []) as $zone)
                                <option value="{{ $zone['zone'] }}">{{ $zone['zone'] }} ({{ $zone['fee_label'] }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="checkout-slot" class="block text-sm font-semibold mb-1">Jadwal Kirim</label>
                        <select id="checkout-slot" name="delivery_slot" required class="w-full rounded px-3 py-2.5 text-sm border tap-target" style="background-color: var(--bg); border-color: var(--border); color: var(--ink);">
                            <option value="H-2 Idul Adha">H-2 Idul Adha</option>
                            <option value="H-1 Idul Adha">H-1 Idul Adha</option>
                            <option value="H-3 Idul Adha">H-3 Idul Adha</option>
                            <option value="Hari Tasyrik (H+1)">Hari Tasyrik (H+1)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="checkout-address" class="block text-sm font-semibold mb-1">Alamat Lengkap Lokasi Penurunan</label>
                    <textarea id="checkout-address" name="delivery_address" rows="2" required placeholder="Nama masjid / jalan, RT/RW, kelurahan, patokan armada" class="w-full rounded px-3 py-2 text-sm border" style="background-color: var(--bg); border-color: var(--border); color: var(--ink);"></textarea>
                </div>

                <div>
                    <label for="checkout-shahibul" class="block text-sm font-semibold mb-1">Nama Shahibul Qurban (Opsional, maks. 7 nama per ekor)</label>
                    <textarea id="checkout-shahibul" name="shahibul_names" rows="2" placeholder="Tulis 1 sampai 7 nama pekurban per ekor sapi" class="w-full rounded px-3 py-2 text-sm border" style="background-color: var(--bg); border-color: var(--border); color: var(--ink);"></textarea>
                </div>

                <button id="checkout-submit-btn" type="submit" class="btn-accent w-full py-3 px-4 rounded font-bold text-sm tap-target">
                    Buat Ringkasan Pesanan &amp; Tautan WhatsApp
                </button>
            </form>
        </div>
    </div>

    <script id="qurban-catalog-data" type="application/json">@json(config('qurban.cattle', []))</script>
    <script id="qurban-zones-data" type="application/json">@json(config('qurban.delivery_zones', []))</script>
    <script id="qurban-store-data" type="application/json">@json(['whatsapp' => config('qurban.store.whatsapp', '6281200000000')])</script>
</body>
</html>

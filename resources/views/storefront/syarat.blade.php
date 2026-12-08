@extends('layouts.app')

@section('title', 'Syarat Sah Qurban Sapi & Ketentuan Pemesanan | Sapi Murah')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-12">
        <header class="space-y-3 border-b pb-6" style="border-color: var(--border);">
            <a href="{{ route('home') }}" class="text-sm font-semibold underline underline-offset-4 inline-block py-1">
                Kembali ke Katalog Sapi
            </a>
            <h1 class="font-display font-bold text-3xl sm:text-4xl">Syarat Sah Qurban Sapi &amp; Ketentuan Pemesanan</h1>
            <p class="text-base max-w-2xl" style="color: var(--ink-muted);">
                Panduan ringkas pemeriksaan kelayakan hewan qurban jenis sapi menurut ketentuan syariat dan standar pengantaran Sapi Murah menjelang Idul Adha.
            </p>
        </header>

        <section class="space-y-4">
            <h2 class="font-display font-bold text-2xl">1. Kriteria Kelayakan Sapi Qurban</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($shariaChecks as $check)
                    <div class="surface-card rounded-xl p-5 space-y-1.5">
                        <h3 class="font-bold text-base">{{ $check['title'] }}</h3>
                        <p class="text-sm leading-relaxed" style="color: var(--ink-muted);">{{ $check['detail'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="space-y-4">
            <h2 class="font-display font-bold text-2xl">2. Jadwal Pengantaran &amp; Wilayah Layanan</h2>
            <div class="surface-card rounded-xl overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="border-b" style="background-color: var(--surface-alt); border-color: var(--border);">
                            <th class="px-4 py-3 font-bold">Wilayah Tujuan</th>
                            <th class="px-4 py-3 font-bold">Tarif Armada</th>
                            <th class="px-4 py-3 font-bold">Jadwal Pengantaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($deliveryZones as $zone)
                            <tr class="border-b last:border-b-0" style="border-color: var(--border);">
                                <td class="px-4 py-3 font-medium">{{ $zone['zone'] }}</td>
                                <td class="px-4 py-3 tabular-nums font-semibold">{{ $zone['fee_label'] }}</td>
                                <td class="px-4 py-3" style="color: var(--ink-muted);">{{ $zone['schedule'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section id="ketentuan" class="surface-alt rounded-xl p-6 space-y-3">
            <h2 class="font-display font-bold text-2xl">3. Ketentuan Pemesanan Statis &amp; Privasi</h2>
            <p class="text-sm leading-relaxed" style="color: var(--ink-muted);">
                Website Sapi Murah ini beroperasi dalam mode katalog statis tanpa database. Daftar sapi yang Anda pilih disimpan secara lokal pada peramban (localStorage) agar mudah disusun sebelum dikirimkan ke admin kandang.
            </p>
            <p class="text-sm leading-relaxed" style="color: var(--ink-muted);">
                Data pemesan (nama, nomor WhatsApp, alamat kirim, dan daftar nama shahibul qurban) hanya digunakan untuk menyusun ringkasan pesanan dan tautan konfirmasi WhatsApp, tidak disimpan ke basis data permanen atau dibagikan kepada pihak lain.
            </p>
            <div class="pt-2">
                <a href="{{ route('home') }}#katalog" class="btn-primary px-5 py-2.5 rounded font-semibold text-sm tap-target inline-flex items-center">
                    Mulai Pilih Sapi di Katalog
                </a>
            </div>
        </section>
    </div>
@endsection

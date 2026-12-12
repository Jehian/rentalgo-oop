@extends('layouts.public')

@section('title', 'Beranda')

@section('full')
    @php
        // object-position per foto agar kendaraan tetap terlihat saat hero dipotong (terutama di layar sempit).
        $slides = [
            ['file' => 'suv.jpg', 'position' => 'object-[50%_80%]'],
            ['file' => 'scooter.jpg', 'position' => 'object-[50%_65%]'],
            ['file' => 'sunset.jpg', 'position' => 'object-[30%_80%]'],
            ['file' => 'motorcycle.jpg', 'position' => 'object-[50%_85%]'],
        ];

        $dpPercent = (int) round($pricingConfig['dp_rate'] * 100);

        $steps = [
            ['title' => 'Pilih kendaraan', 'text' => 'Buka katalog dan pilih unit yang tersedia. Estimasi biaya langsung terlihat sebelum Anda memesan.'],
            ['title' => 'Booking dan bayar', 'text' => "Masuk atau daftar, pilih tanggal sewa, lalu bayar lunas atau DP {$dpPercent}%. Sisanya dilunasi di tempat."],
            ['title' => 'Tunggu konfirmasi', 'text' => 'Admin atau Staff mengonfirmasi pembayaran. Pantau statusnya di Pesanan Saya.'],
        ];
    @endphp

    <section class="relative isolate overflow-hidden bg-slate-950 text-white">
        {{-- Slideshow dekoratif, cross-fade murni CSS (animate-hero-fade: 6 detik per foto, 4 foto). Delay dimulai dari -25 detik agar foto pertama langsung tampil penuh saat halaman dibuka.
             Sengaja tanpa varian motion-reduce: yang berubah hanya opacity (tanpa gerakan), dan mesin yang mematikan animasi OS (hemat daya, RDP, "Animation effects" mati) tetap harus melihat foto berganti. --}}
        <div class="absolute inset-0 -z-10" aria-hidden="true">
            @foreach ($slides as $slide)
                <img
                    src="{{ asset('images/hero/'.$slide['file']) }}"
                    alt=""
                    decoding="async"
                    @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif
                    style="animation-delay: {{ $loop->index * 6 - 25 }}s"
                    class="absolute inset-0 size-full animate-hero-fade object-cover {{ $loop->first ? '' : 'opacity-0' }} {{ $slide['position'] }}"
                >
            @endforeach
            {{-- Pelindung teks: rata gelap di layar sempit, di layar lebar hanya sisi kiri (tempat teks) yang digelapkan agar foto tetap cerah. --}}
            <div class="absolute inset-0 bg-slate-950/60 md:bg-transparent md:bg-linear-to-r md:from-slate-950/85 md:via-slate-950/50 md:to-slate-950/10"></div>
        </div>

        <div class="mx-auto flex min-h-[32rem] max-w-6xl flex-col justify-center px-4 py-20 sm:px-6 lg:min-h-[40rem]">
            <h1 class="max-w-2xl text-balance text-5xl font-extrabold leading-[0.98] tracking-tighter sm:text-6xl lg:text-7xl">
                Sewa mobil dan motor.
            </h1>
            <p class="mt-5 text-xl font-medium text-slate-200">Pesan mudah, langsung jalan.</p>

            <div class="mt-8">
                <x-button :href="route('portal.vehicles.index')" variant="outline" size="lg">Lihat Kendaraan</x-button>
            </div>
        </div>
    </section>

    <section id="cara-sewa" aria-labelledby="steps-heading">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-24">
            <h2 id="steps-heading" class="text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Cara sewa</h2>

            <ol class="mt-10 grid gap-10 md:grid-cols-3 md:gap-8">
                @foreach ($steps as $step)
                    <li class="border-t-2 border-slate-950 pt-5">
                        <p class="text-4xl font-extrabold tracking-tighter text-slate-950 tabular-nums" aria-hidden="true">{{ $loop->iteration }}</p>
                        <h3 class="mt-4 text-lg font-semibold text-slate-950">{{ $step['title'] }}</h3>
                        <p class="mt-2 max-w-xs leading-relaxed text-slate-600">{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
@endsection

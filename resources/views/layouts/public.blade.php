<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Katalog Kendaraan') — RentalGo</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col font-public text-slate-800 antialiased">
    @php
        $customer = auth('customer')->user();

        $navLinks = [
            ['label' => 'Beranda', 'href' => route('home'), 'active' => request()->routeIs('home')],
            ['label' => 'Katalog', 'href' => route('portal.vehicles.index'), 'active' => request()->routeIs('portal.*')],
        ];

        if ($customer) {
            $navLinks[] = ['label' => 'Pesanan Saya', 'href' => route('customer.rentals.index'), 'active' => request()->routeIs('customer.rentals.*')];
        }

        $profileActive = request()->routeIs('customer.profile.*');

        $footerLinks = [
            'Layanan' => [
                ['label' => 'Sewa Mobil', 'href' => route('portal.vehicles.index', ['type' => 'car'])],
                ['label' => 'Sewa Motor', 'href' => route('portal.vehicles.index', ['type' => 'motorcycle'])],
                ['label' => 'Semua Kendaraan', 'href' => route('portal.vehicles.index')],
            ],
            'Akun' => $customer
                ? [
                    ['label' => 'Pesanan Saya', 'href' => route('customer.rentals.index')],
                    ['label' => 'Profil', 'href' => route('customer.profile.edit')],
                ]
                : [
                    ['label' => 'Masuk', 'href' => route('customer.login')],
                    ['label' => 'Daftar', 'href' => route('customer.register')],
                ],
            'Bantuan' => [
                ['label' => 'Cara sewa', 'href' => route('home').'#cara-sewa'],
                // Alamat contoh (domain .test tidak punya surel sungguhan); ganti bila tim punya surel resmi.
                ['label' => 'Hubungi kami', 'href' => 'mailto:halo@rentalgo.test'],
            ],
        ];
    @endphp

    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex h-14 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 md:grid md:grid-cols-[1fr_auto_1fr]">
            <a href="{{ route('home') }}" class="text-base font-bold text-slate-900">RentalGo</a>

            <nav class="hidden items-center gap-6 text-sm md:flex" aria-label="Navigasi portal">
                @foreach ($navLinks as $link)
                    <a
                        href="{{ $link['href'] }}"
                        class="{{ $link['active'] ? 'font-semibold text-indigo-600' : 'text-slate-600 hover:text-slate-900' }}"
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex min-w-0 items-center justify-end gap-2 text-sm md:gap-5">
                @if ($customer)
                    <div class="relative" data-account-menu>
                        <button
                            type="button"
                            data-account-toggle
                            aria-label="Menu akun"
                            aria-expanded="false"
                            aria-controls="account-menu-panel"
                            class="{{ $profileActive ? 'text-indigo-600' : 'text-slate-600' }} flex size-9 items-center justify-center rounded-full bg-slate-100 transition hover:bg-slate-200 aria-expanded:bg-slate-200"
                        >
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M4.5 20a7.5 7.5 0 0 1 15 0" />
                            </svg>
                        </button>

                        <div id="account-menu-panel" data-account-panel hidden class="absolute right-0 top-full z-30 mt-4 w-60 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl ring-1 ring-black/5">
                            <div class="border-b border-slate-100 px-4 py-3">
                                <p class="truncate font-semibold text-slate-900">{{ $customer->name }}</p>
                                @if ($customer->email)
                                    <p class="truncate text-xs text-slate-500">{{ $customer->email }}</p>
                                @endif
                            </div>
                            <a href="{{ route('customer.profile.edit') }}" class="block px-4 py-2.5 transition hover:bg-slate-50 {{ $profileActive ? 'font-semibold text-indigo-600' : 'text-slate-700' }}">Profil</a>
                            <form method="POST" action="{{ route('customer.logout') }}" class="border-t border-slate-100">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2.5 text-left text-slate-700 transition hover:bg-slate-50">Keluar</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('customer.login') }}" class="hidden font-medium text-slate-600 hover:text-slate-900 md:inline">Masuk</a>
                    <a href="{{ route('customer.register') }}" class="hidden font-medium text-slate-600 hover:text-slate-900 md:inline">Daftar</a>
                @endif

                <button
                    type="button"
                    data-public-menu-toggle
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    aria-controls="public-mobile-menu"
                    class="rounded-md p-1.5 text-slate-600 hover:bg-slate-100 md:hidden"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="public-mobile-menu" data-public-menu class="hidden border-t border-slate-200 bg-white px-4 py-3 md:hidden">
            <nav class="space-y-1 text-sm" aria-label="Navigasi seluler">
                @foreach ($navLinks as $link)
                    <a href="{{ $link['href'] }}" class="block rounded-md px-2 py-1.5 text-slate-700 hover:bg-slate-100">{{ $link['label'] }}</a>
                @endforeach

                @unless ($customer)
                    <a href="{{ route('customer.login') }}" class="block rounded-md px-2 py-1.5 text-slate-700 hover:bg-slate-100">Masuk</a>
                    <a href="{{ route('customer.register') }}" class="block rounded-md px-2 py-1.5 text-slate-700 hover:bg-slate-100">Daftar</a>
                @endunless
            </nav>
        </div>
    </header>

    <main class="flex-1">
        <x-flash :validation="true" />

        {{-- Halaman yang butuh section selebar layar (landing) memakai @section('full'); halaman lain tetap di container. --}}
        @hasSection('full')
            @yield('full')
        @else
            <div class="mx-auto w-full max-w-6xl px-4 py-6 sm:px-6">
                @yield('content')
            </div>
        @endif
    </main>

    <footer class="bg-slate-950 text-slate-400">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:py-16">
            <div class="grid gap-10 lg:grid-cols-[1.2fr_2fr] lg:gap-16">
                <div>
                    <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-tight text-white">RentalGo</a>
                    <p class="mt-3 font-medium text-slate-200">Pesan mudah, langsung jalan.</p>
                    <p class="mt-3 max-w-xs text-sm leading-relaxed">
                        Rental mobil dan motor dengan booking online. Pilih kendaraan, pesan, lalu pantau status sewa dari satu tempat.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-8 sm:grid-cols-3">
                    @foreach ($footerLinks as $title => $links)
                        <div>
                            <h2 class="text-sm font-semibold text-white">{{ $title }}</h2>
                            <ul class="mt-4 space-y-3 text-sm">
                                @foreach ($links as $link)
                                    <li><a href="{{ $link['href'] }}" class="transition hover:text-white">{{ $link['label'] }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="mx-auto flex max-w-6xl flex-col gap-1 px-4 py-5 text-xs sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <p>© {{ date('Y') }} RentalGo. Seluruh hak cipta dilindungi.</p>
                <p>Tarif dalam Rupiah (IDR)</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

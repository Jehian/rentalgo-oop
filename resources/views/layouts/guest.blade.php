<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') — RentalGo</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-public text-slate-800 antialiased">
    <div class="flex min-h-full items-center justify-center px-4 py-10 sm:px-6">
        <div class="w-full max-w-md">
            <div class="mb-6 text-center">
                <a href="{{ route('home') }}" class="text-xl font-bold text-slate-900">RentalGo</a>
                <p class="mt-1 text-xs text-slate-500">Sistem Rental Kendaraan</p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <x-flash />

                @yield('content')
            </div>

            <p class="mt-6 text-center text-xs text-slate-500">
                © {{ date('Y') }} RentalGo
            </p>
        </div>
    </div>

    @stack('scripts')
</body>
</html>

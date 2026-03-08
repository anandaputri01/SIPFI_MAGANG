<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SIPFI - DPUPR JAWA TENGAH')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="antialiased text-white bg-dpupr-blue-dark flex flex-col min-h-screen" x-data="{ scrolled: false }"
    @scroll.window="scrolled = (window.pageYOffset > 20)">

    <!-- Navigation -->
    <nav
        class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 bg-dpupr-yellow border-b border-dpupr-yellow-dark/20 shadow-md py-4">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <a href="/" class="flex items-center space-x-4 group cursor-pointer">
                <div
                    class="bg-white/90 p-1.5 rounded-xl group-hover:scale-110 transition-transform duration-300 shadow-lg shadow-blue-900/10">
                    <img src="{{ asset('images/logo-jateng.png') }}" alt="Logo Jateng" class="w-10 h-10 object-contain">
                </div>
                <div>
                    <h1 class="font-black text-2xl md:text-3xl tracking-tighter text-dpupr-blue leading-none">SIPFI</h1>
                    <p class="text-[11px] font-black tracking-[0.25em] uppercase text-dpupr-blue leading-none mt-1.5">
                        DPUPR JAWA TENGAH</p>
                </div>
            </a>

            <div class="flex items-center space-x-4 md:space-x-8">
                <a href="/" class="font-medium text-dpupr-blue/80 hover:text-dpupr-blue transition-colors">Beranda</a>
                <a href="/login"
                    class="font-bold text-dpupr-blue/60 hover:text-dpupr-blue transition-colors text-sm uppercase tracking-widest flex items-center gap-2">
                    <i data-lucide="user-cog" class="w-4 h-4"></i>
                    Admin
                </a>
                <a href="/lapor"
                    class="bg-dpupr-blue text-white font-bold px-5 py-2 md:px-6 md:py-2.5 rounded-full hover:bg-dpupr-blue-dark hover:scale-105 transition-all duration-300 shadow-md">Lapor
                    Sekarang</a>
            </div>
        </div>
    </nav>

    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dpupr-blue-dark py-12 text-blue-100/40">
        <div class="container mx-auto px-6 text-center">
            <p class="text-[10px] md:text-xs uppercase tracking-[0.3em] font-medium leading-relaxed">
                &copy; {{ date('Y') }} Dinas Pekerjaan Umum dan Penataan Ruang Provinsi Jawa Tengah.
            </p>
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>

</html>
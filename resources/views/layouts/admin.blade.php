<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel - SIPFI')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="antialiased text-white bg-dpupr-blue-dark flex flex-col min-h-screen">

    <!-- Admin Specific Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-dpupr-yellow border-b border-dpupr-yellow-dark/20 py-4 shadow-md">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <div class="flex items-center space-x-6">
                <a href="/admin/dashboard" class="flex items-center space-x-3 group text-dpupr-blue">
                    <div
                        class="bg-white p-2 rounded-xl shadow-lg shadow-blue-900/10 transition-transform group-hover:scale-110">
                        <img src="{{ asset('images/logo-jateng.png') }}" alt="Logo" class="w-8 h-8 object-contain">
                    </div>
                    <div>
                        <h1 class="font-black text-lg tracking-tighter uppercase italic">SIPFI<span
                                class="text-dpupr-blue/60">ADMIN</span></h1>
                    </div>
                </a>
                <div class="hidden md:flex items-center space-x-1 pl-6 border-l border-dpupr-blue/10">
                    <a href="/admin/dashboard"
                        class="px-4 py-2 rounded-xl {{ Request::is('admin/dashboard') ? 'bg-dpupr-blue text-white shadow-sm' : 'text-dpupr-blue/60 hover:text-dpupr-blue hover:bg-white/40' }} font-bold text-xs uppercase tracking-widest transition-all">Dashboard</a>
                    <a href="/admin/reports"
                        class="px-4 py-2 rounded-xl {{ Request::is('admin/reports*') ? 'bg-dpupr-blue text-white shadow-sm' : 'text-dpupr-blue/60 hover:text-dpupr-blue hover:bg-white/40' }} transition-all text-xs uppercase tracking-widest font-bold">Data
                        Laporan</a>
                    @if(Auth::user()->role === 'super_admin')
                    <a href="/admin/users"
                        class="px-4 py-2 rounded-xl {{ Request::is('admin/users*') ? 'bg-dpupr-blue text-white shadow-sm' : 'text-dpupr-blue/60 hover:text-dpupr-blue hover:bg-white/40' }} transition-all text-xs uppercase tracking-widest font-bold">Manajemen User</a>
                    @endif
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <div class="flex flex-col items-end mr-2 hidden sm:flex text-dpupr-blue">
                    <span class="text-[10px] font-black uppercase tracking-widest leading-none opacity-60">
                        {{ Auth::user()->role === 'super_admin' ? 'Super Admin' : 'Administrator' }}
                    </span>
                    <span class="text-xs font-bold tracking-tight">{{ Auth::user()->name }}</span>
                </div>
                <div class="relative group" x-data="{ open: false }">
                    <button @click="open = !open"
                        class="w-10 h-10 rounded-full bg-dpupr-blue flex items-center justify-center shadow-lg border-2 border-white/20 active:scale-95 transition-transform overflow-hidden hover:bg-dpupr-blue-dark">
                        <i data-lucide="user" class="text-dpupr-yellow w-6 h-6"></i>
                    </button>
                    <!-- Simple Dropdown -->
                    <div x-show="open" @click.away="open = false"
                        class="absolute right-0 mt-4 w-48 bg-white rounded-2xl shadow-2xl py-2 border border-gray-100 animate-in fade-in zoom-in duration-200">
                        <a href="{{ route('password.change') }}"
                            class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-gray-600 hover:bg-gray-50 hover:text-dpupr-blue transition-colors {{ Request::is('admin/change-password') ? 'bg-blue-50 text-dpupr-blue' : '' }}">
                            <i data-lucide="key-round" class="w-4 h-4"></i>
                            Ganti Password
                        </a>
                        <div class="h-px bg-gray-100 my-1"></div>
                        <form action="{{ route('logout') }}" method="POST" id="logout-form" style="display: none;">
                            @csrf
                        </form>
                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                            class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-red-500 hover:bg-red-50 transition-colors">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Admin Footer -->
    <footer class="bg-black/20 py-8 text-blue-100/20 border-t border-white/5">
        <div class="container mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-[10px] uppercase tracking-[0.3em] font-medium leading-relaxed">
                Management Panel &copy; {{ date('Y') }} DPUPR Jawa Tengah
            </p>
            <div class="flex items-center gap-4 text-[10px] uppercase tracking-widest font-black">
                <span>Versi 1.0.0</span>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>

</html>
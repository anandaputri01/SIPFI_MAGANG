@extends('layouts.app')

@section('title', 'Beranda - SIPFI DPUPR JAWA TENGAH')

@section('content')
    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center pt-20 overflow-hidden bg-dpupr-blue-dark text-white">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/background_login.png') }}" alt="Background" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-dpupr-blue-dark/80 backdrop-blur-[2px]"></div>
        </div>
        <div class="container mx-auto px-6 relative z-10 grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-8 animate-in fade-in slide-in-from-left duration-1000">
                <div
                    class="inline-flex items-center space-x-2 bg-white/10 px-4 py-2 rounded-full border border-white/20 backdrop-blur-sm shadow-sm">
                    <span class="flex h-2 w-2 rounded-full bg-dpupr-yellow animate-pulse"></span>
                    <span class="text-sm font-medium text-blue-100">Sistem Pelaporan Fasilitas Internal</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-bold leading-tight">
                    Fasilitas Rusak? <br>
                    <span class="text-3xl md:text-5xl text-dpupr-yellow italic font-medium block mt-2">Laporkan Segera ke
                        Kami.</span>
                </h1>
                <p class="text-lg text-blue-100 max-w-lg leading-relaxed">
                    Laporkan kerusakan sarana dan prasarana kantor di lingkungan DPUPR Jawa Tengah dengan cepat dan
                    transparan melalui sistem SIPFI.
                </p>
                <div class="flex flex-wrap items-center gap-6 pt-4">
                    <a href="/lapor"
                        class="group flex items-center space-x-3 bg-white text-dpupr-blue font-bold px-8 py-4 rounded-2xl hover:bg-dpupr-yellow hover:scale-105 transition-all duration-300 shadow-xl shadow-blue-900/20">
                        <span>Buat Laporan Baru</span>
                        <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                    </a>

                    <!-- QR Code Quick Scan -->
                    <div x-data="{ openQR: false }" class="relative">
                        <div @click="openQR = true"
                            class="flex items-center gap-4 bg-white/5 p-3 pr-6 rounded-2xl border border-white/10 backdrop-blur-sm group hover:bg-white/10 transition-all cursor-pointer shadow-lg active:scale-95"
                            title="Klik untuk memperbesar QR Code">
                            <div class="p-2 bg-white rounded-xl shadow-lg group-hover:rotate-6 transition-transform">
                                <img src="{{ asset('images/barcode.png') }}" alt="QR Code Lapor" class="w-12 h-12">
                            </div>
                            <div>
                                <p
                                    class="text-[10px] font-black uppercase tracking-widest text-dpupr-yellow leading-none mb-1">
                                    Cepat & Praktis</p>
                                <p class="text-sm font-bold text-white leading-none">Scan QR Lapor</p>
                            </div>
                        </div>

                        <!-- Mini Modal / Popup -->
                        <div x-show="openQR" x-transition.opacity @click.away="openQR = false"
                            class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-dpupr-blue-dark/80 backdrop-blur-sm">
                            <div
                                class="bg-white p-6 rounded-[2rem] shadow-2xl max-w-[280px] w-full relative animate-in zoom-in duration-300">
                                <button @click="openQR = false"
                                    class="absolute -top-3 -right-3 bg-red-500 text-white p-2 rounded-full shadow-lg hover:scale-110 transition-transform">
                                    <i data-lucide="x" class="w-4 h-4"></i>
                                </button>
                                <div class="text-center space-y-4">
                                    <img src="{{ asset('images/barcode.png') }}" alt="QR Code Lapor"
                                        class="w-full h-auto rounded-xl shadow-sm border border-gray-100">
                                    <div>
                                        <p class="text-dpupr-blue font-black uppercase tracking-widest text-xs">Scan Barcode
                                        </p>
                                        <p class="text-gray-400 text-[9px] font-bold uppercase tracking-tight mt-1">Akses
                                            cepat formulir pelaporan</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hidden md:block relative animate-in fade-in zoom-in duration-1000 delay-300">
                <div
                    class="relative z-10 bg-white/10 backdrop-blur-md p-6 rounded-[32px] shadow-2xl border border-white/20">
                    <div class="grid grid-cols-4 gap-4">
                        <div
                            class="bg-white/10 p-4 rounded-2xl border border-white/10 hover:bg-white/20 transition-all group text-center aspect-square flex flex-col items-center justify-center">
                            <i data-lucide="bar-chart-2"
                                class="w-8 h-8 text-dpupr-yellow mb-3 group-hover:scale-110 transition-transform"></i>
                            <div class="text-2xl font-bold">{{ number_format($totalAduan) }}</div>
                            <div class="text-[10px] text-blue-100 uppercase tracking-wider font-bold">Total Laporan</div>
                        </div>
                        <div
                            class="bg-white/10 p-4 rounded-2xl border border-white/10 hover:bg-white/20 transition-all group text-center aspect-square flex flex-col items-center justify-center">
                            <i data-lucide="clipboard-list"
                                class="w-8 h-8 text-dpupr-yellow mb-3 group-hover:scale-110 transition-transform"></i>
                            <div class="text-2xl font-bold">{{ number_format($laporanSelesai) }}</div>
                            <div class="text-[10px] text-blue-100 uppercase tracking-wider font-bold">Laporan Selesai</div>
                        </div>
                        <div
                            class="bg-white/10 p-4 rounded-2xl border border-white/10 hover:bg-white/20 transition-all group text-center aspect-square flex flex-col items-center justify-center">
                            <i data-lucide="refresh-cw"
                                class="w-8 h-8 text-dpupr-yellow mb-3 group-hover:scale-110 transition-transform"></i>
                            <div class="text-2xl font-bold">{{ number_format($laporanDiproses) }}</div>
                            <div class="text-[10px] text-blue-100 uppercase tracking-wider font-bold">Laporan Diproses</div>
                        </div>
                        <div
                            class="bg-white/10 p-4 rounded-2xl border border-white/10 hover:bg-white/20 transition-all group text-center aspect-square flex flex-col items-center justify-center">
                            <i data-lucide="clock"
                                class="w-8 h-8 text-dpupr-yellow mb-3 group-hover:scale-110 transition-transform"></i>
                            <div class="text-2xl font-bold">{{ number_format($laporanMenunggu) }}</div>
                            <div class="text-[10px] text-blue-100 uppercase tracking-wider font-bold">Laporan Menunggu</div>
                        </div>
                    </div>

                    <div
                        class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between text-[10px] uppercase tracking-widest font-bold text-blue-100/70">
                        <span class="flex items-center gap-2">
                            <i data-lucide="calendar" class="w-3 h-3 text-dpupr-yellow"></i>
                            Periode Laporan
                        </span>
                        <span>
                            {{ $minDate ? \Carbon\Carbon::parse($minDate)->format('d/m/Y') : '-' }}
                            <span class="mx-2 text-dpupr-yellow">/</span>
                            {{ $maxDate ? \Carbon\Carbon::parse($maxDate)->format('d/m/Y') : '-' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </section>

@endsection
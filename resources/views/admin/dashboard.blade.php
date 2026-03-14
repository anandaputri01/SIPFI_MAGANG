@extends('layouts.admin')

@section('title', 'Admin Dashboard - SIPFI')

@section('content')
    <!-- Dashboard Section -->
    <section class="min-h-screen pt-32 pb-20 bg-dpupr-blue-dark relative overflow-hidden">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/background_login.png') }}" alt="Background" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-dpupr-blue-dark/80 backdrop-blur-[2px]"></div>
        </div>
        <div class="container mx-auto px-6 relative z-10">

            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                <div class="space-y-2">
                    <div
                        class="inline-flex items-center space-x-2 bg-dpupr-yellow/10 px-4 py-2 rounded-full border border-dpupr-yellow/20 backdrop-blur-sm">
                        <span class="flex h-2 w-2 rounded-full bg-dpupr-yellow animate-pulse"></span>
                        <span class="text-[10px] font-bold text-dpupr-yellow uppercase tracking-[0.2em]">Dashboard
                            Panel</span>
                    </div>
                    <h1 class="text-4xl md:text-5xl font-black text-white uppercase tracking-tighter">Statistik <span
                            class="text-dpupr-yellow italic">Laporan</span></h1>
                    <p class="text-blue-100/60 max-w-md font-medium">Monitoring data aduan fasilitas internal DPUPR secara
                        real-time dan transparan.</p>
                </div>

                <!-- Year Selector -->
                <div class="flex items-center gap-3 bg-white/5 backdrop-blur-xl p-2 rounded-3xl border border-white/10">
                    <a href="?year={{ $year - 1 }}" class="p-3 hover:bg-white/10 rounded-2xl transition-colors text-white">
                        <i data-lucide="chevron-left" class="w-5 h-5"></i>
                    </a>
                    <div class="px-6 text-center">
                        <span class="block text-[10px] uppercase tracking-widest text-blue-200/50 font-bold">Tahun
                            Data</span>
                        <span class="text-2xl font-black text-white">{{ $year }}</span>
                    </div>
                    <a href="?year={{ $year + 1 }}" class="p-3 hover:bg-white/10 rounded-2xl transition-colors text-white">
                        <i data-lucide="chevron-right" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>

            <!-- Stats Overview Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                <div
                    class="bg-white/5 backdrop-blur-md p-8 rounded-[32px] border border-white/10 group hover:bg-white/10 transition-all duration-500">
                    <div
                        class="w-14 h-14 bg-dpupr-yellow rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-dpupr-yellow/20 group-hover:scale-110 transition-transform">
                        <i data-lucide="bar-chart-3" class="text-dpupr-blue w-7 h-7"></i>
                    </div>
                    <div class="text-4xl font-black text-white mb-1">{{ number_format($totalAduan) }}</div>
                    <div class="text-xs text-blue-200/60 uppercase tracking-widest font-bold">Total Aduan</div>
                </div>

                <div
                    class="bg-white/5 backdrop-blur-md p-8 rounded-[32px] border border-white/10 group hover:bg-white/10 transition-all duration-500">
                    <div
                        class="w-14 h-14 bg-orange-400 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-orange-400/20 group-hover:scale-110 transition-transform">
                        <i data-lucide="clock" class="text-white w-7 h-7"></i>
                    </div>
                    <div class="text-4xl font-black text-white mb-1">{{ number_format($laporanMenunggu) }}</div>
                    <div class="text-xs text-blue-200/60 uppercase tracking-widest font-bold">Menunggu Antrian</div>
                </div>

                <div
                    class="bg-white/5 backdrop-blur-md p-8 rounded-[32px] border border-white/10 group hover:bg-white/10 transition-all duration-500">
                    <div
                        class="w-14 h-14 bg-blue-500 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-blue-500/20 group-hover:scale-110 transition-transform">
                        <i data-lucide="refresh-cw" class="text-white w-7 h-7"></i>
                    </div>
                    <div class="text-4xl font-black text-white mb-1">{{ number_format($laporanDiproses) }}</div>
                    <div class="text-xs text-blue-200/60 uppercase tracking-widest font-bold">Dalam Pengerjaan</div>
                </div>

                <div
                    class="bg-white/5 backdrop-blur-md p-8 rounded-[32px] border border-white/10 group hover:bg-white/10 transition-all duration-500">
                    <div
                        class="w-14 h-14 bg-green-400 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-green-400/20 group-hover:scale-110 transition-transform">
                        <i data-lucide="check-circle-2" class="text-white w-7 h-7"></i>
                    </div>
                    <div class="text-4xl font-black text-white mb-1">{{ number_format($laporanSelesai) }}</div>
                    <div class="text-xs text-blue-200/60 uppercase tracking-widest font-bold">Sudah Selesai</div>
                </div>
            </div>

            <!-- Main Chart Card -->
            <div
                class="bg-white rounded-[48px] shadow-2xl shadow-black/40 overflow-hidden relative border border-white/10 animate-in fade-in slide-in-from-bottom duration-1000 delay-300">
                <div
                    class="bg-amber-50 p-8 md:p-12 border-b-4 border-dpupr-yellow flex flex-col md:flex-row justify-between items-center gap-6">
                    <div>
                        <h3 class="text-2xl font-black text-dpupr-blue uppercase tracking-tight">Grafik Intensitas Aduan
                        </h3>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-none mt-1">
                            Perbandingan Frekuensi Laporan Per Bulan</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 bg-dpupr-blue rounded-full"></span>
                        <span class="text-[11px] font-black text-dpupr-blue/60 uppercase tracking-widest">Tahun
                            Terpilih</span>
                    </div>
                </div>

                <div class="p-8 md:p-16 bg-white min-h-[450px] relative">
                    <canvas id="reportsChart"></canvas>
                </div>
            </div>

        </div>
    </section>

    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('reportsChart').getContext('2d');

            // Premium Gradient for the chart
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(0, 66, 124, 0.8)');
            gradient.addColorStop(1, 'rgba(0, 66, 124, 0.05)');

            const data = {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Jumlah Aduan',
                    data: @json($chartData),
                    backgroundColor: gradient,
                    borderColor: '#00427c',
                    borderWidth: 4,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#FFC800',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 3,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            };

            const config = {
                type: 'line',
                data: data,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#00427c',
                            titleFont: { size: 14, weight: 'bold' },
                            bodyFont: { size: 13 },
                            padding: 15,
                            displayColors: false,
                            cornerRadius: 15
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            suggestedMax: 10,
                            grid: {
                                color: 'rgba(0,0,0,0.05)',
                                drawBorder: false
                            },
                            ticks: {
                                precision: 0,
                                font: { weight: 'bold' },
                                color: '#94a3b8'
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: {
                                font: { weight: 'bold' },
                                color: '#94a3b8'
                            }
                        }
                    }
                }
            };

            const myChart = new Chart(ctx, config);
        });
    </script>
@endsection
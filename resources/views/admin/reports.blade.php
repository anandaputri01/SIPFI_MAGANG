@extends('layouts.admin')

@section('title', 'Data Laporan - SIPFI')

@section('content')
    <!-- Reports Data Section -->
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
                        <span class="text-[10px] font-bold text-dpupr-yellow uppercase tracking-[0.2em]">Data
                            Management</span>
                    </div>
                    <h1 class="text-4xl md:text-5xl font-black text-white uppercase tracking-tighter">Data <span
                            class="text-dpupr-yellow italic">Laporan</span></h1>
                    <p class="text-blue-100/60 max-w-md font-medium">Daftar rekapan laporan kerusakan fasilitas internal
                        yang masuk ke sistem.</p>
                </div>

                <!-- ExportTools -->
                <div class="flex items-center gap-3">
                    <button type="button" onclick="document.getElementById('export-modal').classList.remove('hidden')"
                        class="flex items-center gap-2 px-6 py-3 bg-white/5 hover:bg-white/10 border border-white/10 rounded-2xl text-xs font-bold uppercase tracking-widest text-white transition-all cursor-pointer">
                        <i data-lucide="download" class="w-4 h-4 text-dpupr-yellow"></i>
                        Export Excel
                    </button>
                </div>
            </div>

            <!-- Export Modal -->
            <div id="export-modal" class="fixed inset-0 z-[60] hidden flex items-center justify-center">
                <div class="absolute inset-0 bg-dpupr-blue-dark/80 backdrop-blur-sm" onclick="closeExportModal()"></div>
                <div
                    class="relative bg-white w-full max-w-md rounded-[32px] shadow-2xl overflow-hidden animate-in zoom-in-95 duration-200">
                    <div class="bg-amber-50 p-6 border-b-4 border-dpupr-yellow flex justify-between items-center">
                        <h3 class="text-lg font-black text-dpupr-blue uppercase tracking-tight flex items-center gap-2">
                            <i data-lucide="file-spreadsheet" class="w-5 h-5"></i> Export Data
                        </h3>
                        <button type="button" onclick="closeExportModal()"
                            class="text-gray-400 hover:text-red-500 transition-colors">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>
                    <form action="{{ route('reports.export') }}" method="GET" class="p-8 space-y-6">
                        <div class="space-y-4">
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-widest text-center mb-6">Pilih
                                Rentang Tanggal Laporan</p>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-2">Dari
                                    Tanggal</label>
                                <input type="date" name="start_date" id="start_date_export"
                                    class="w-full bg-gray-50 border-2 border-transparent focus:border-dpupr-yellow rounded-2xl p-4 text-xs font-bold text-dpupr-blue outline-none transition-all">
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-2">Sampai
                                    Tanggal</label>
                                <input type="date" name="end_date" id="end_date_export"
                                    class="w-full bg-gray-50 border-2 border-transparent focus:border-dpupr-yellow rounded-2xl p-4 text-xs font-bold text-dpupr-blue outline-none transition-all">
                            </div>
                        </div>

                        <div class="pt-4">
                            <button type="submit" onclick="setTimeout(() => closeExportModal(), 500)"
                                class="w-full bg-dpupr-blue hover:bg-blue-900 text-white font-black uppercase tracking-widest py-4 rounded-2xl transition-all shadow-lg shadow-blue-900/20 flex justify-center items-center gap-2">
                                <i data-lucide="download" class="w-5 h-5 text-dpupr-yellow"></i> Unduh Excel
                            </button>
                            <p class="text-[9px] text-center text-gray-400 font-bold uppercase tracking-widest mt-4">
                                Kosongkan tanggal untuk unduh semua</p>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Table Card Container -->
            <div
                class="bg-white rounded-[40px] shadow-2xl shadow-black/40 overflow-hidden border border-white/10 animate-in fade-in slide-in-from-bottom duration-1000">
                <!-- Table Header/Filter Area -->
                <div
                    class="bg-amber-50 p-6 md:px-10 border-b-4 border-dpupr-yellow flex flex-col md:flex-row justify-between items-center gap-4">
                    <form action="/admin/reports" method="GET"
                        class="w-full md:w-auto flex flex-col md:flex-row items-center gap-4">
                        <div class="relative w-full md:w-96">
                            <i data-lucide="search" class="absolute left-4 inset-y-0 my-auto w-4 h-4 text-gray-400"></i>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Data ......."
                                autocomplete="off"
                                class="w-full pl-11 pr-10 py-3 bg-white border border-gray-200 rounded-xl text-sm font-bold text-dpupr-blue placeholder-gray-300 focus:border-dpupr-yellow focus:ring-4 focus:ring-dpupr-yellow/5 transition-all outline-none">
                            @if(request('search'))
                                <a href="/admin/reports{{ request('status') ? '?status=' . request('status') : '' }}"
                                    class="absolute right-4 inset-y-0 my-auto flex items-center justify-center text-gray-400 hover:text-red-500 transition-colors">
                                    <i data-lucide="x" class="w-4 h-4"></i>
                                </a>
                            @endif
                        </div>

                        <div class="relative w-full md:w-48">
                            <i data-lucide="filter"
                                class="absolute left-4 inset-y-0 my-auto w-4 h-4 text-gray-400 z-10 pointer-events-none"></i>
                            <select name="status" onchange="this.form.submit()"
                                class="w-full pl-11 pr-10 py-3 bg-white border border-gray-200 rounded-xl text-sm font-bold text-dpupr-blue placeholder-gray-300 focus:border-dpupr-yellow focus:ring-4 focus:ring-dpupr-yellow/5 transition-all outline-none appearance-none cursor-pointer">
                                <option value="" class="font-bold text-gray-400">Semua Status</option>
                                <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}
                                    class="font-bold text-dpupr-blue">Menunggu</option>
                                <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}
                                    class="font-bold text-dpupr-blue">Diproses</option>
                                <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}
                                    class="font-bold text-dpupr-blue">Selesai</option>
                                <option value="Selesai-Belum Terealisasi" {{ request('status') == 'Selesai-Belum Terealisasi' ? 'selected' : '' }}
                                    class="font-bold text-dpupr-blue">Selesai-Belum Terealisasi</option>
                            </select>
                            <i data-lucide="chevron-down"
                                class="absolute right-4 inset-y-0 my-auto w-4 h-4 text-gray-400 pointer-events-none"></i>
                        </div>
                    </form>
                </div>

                <!-- Responsive Table Wrapper -->
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th
                                    class="px-6 py-6 text-left text-[10px] font-black text-dpupr-blue/40 uppercase tracking-widest border-b border-gray-100 whitespace-nowrap">
                                    ID</th>
                                <th
                                    class="px-6 py-6 text-left text-[10px] font-black text-dpupr-blue/40 uppercase tracking-widest border-b border-gray-100 whitespace-nowrap">
                                    Tanggal</th>
                                <th
                                    class="px-6 py-6 text-left text-[10px] font-black text-dpupr-blue/40 uppercase tracking-widest border-b border-gray-100 whitespace-nowrap">
                                    Nama Barang</th>
                                <th
                                    class="px-6 py-6 text-left text-[10px] font-black text-dpupr-blue/40 uppercase tracking-widest border-b border-gray-100 whitespace-nowrap">
                                    Jenis Perbaikan</th>
                                <th
                                    class="px-6 py-6 text-left text-[10px] font-black text-dpupr-blue/40 uppercase tracking-widest border-b border-gray-100 whitespace-nowrap">
                                    Lokasi / Ruang</th>
                                <th
                                    class="px-6 py-6 text-left text-[10px] font-black text-dpupr-blue/40 uppercase tracking-widest border-b border-gray-100 whitespace-nowrap">
                                    Status</th>
                                <th
                                    class="px-8 py-6 text-right text-[10px] font-black text-dpupr-blue/40 uppercase tracking-widest border-b border-gray-100">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 bg-white">
                            @forelse($reports as $report)
                                <tr class="hover:bg-blue-50/30 transition-colors">
                                    <td class="px-6 py-6">
                                        <span
                                            class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-dpupr-blue/5 text-dpupr-blue font-bold text-xs">#{{ $report->id }}</span>
                                    </td>
                                    <td class="px-6 py-6 whitespace-nowrap">
                                        <span
                                            class="text-xs font-bold text-dpupr-blue">{{ $report->tanggal_laporan ? date('d M Y', strtotime($report->tanggal_laporan)) : $report->created_at->format('d M Y') }}</span>
                                        <span
                                            class="block text-[9px] font-medium text-gray-400 uppercase tracking-widest">{{ $report->created_at->format('H:i') }}
                                            WIB</span>
                                    </td>
                                    <td class="px-6 py-6">
                                        <span
                                            class="text-xs font-bold text-dpupr-blue uppercase">{{ $report->nama_barang }}</span>
                                    </td>
                                    <td class="px-6 py-6">
                                        <span
                                            class="text-xs font-bold text-dpupr-blue uppercase">{{ $report->jenis_perbaikan }}</span>
                                    </td>
                                    <td class="px-6 py-6">
                                        <span
                                            class="text-xs font-bold text-dpupr-blue/80 uppercase tracking-tighter whitespace-nowrap">{{ $report->lokasi_ruang }}</span>
                                    </td>
                                    <td class="px-6 py-6">
                                        @php
                                            $statusClass = match ($report->status) {
                                                'Diproses' => 'bg-blue-500 text-white',
                                                'Selesai' => 'bg-green-500 text-white',
                                                'Selesai-Belum Terealisasi' => 'bg-amber-600 text-white',
                                                default => 'bg-red-500 text-white animate-pulse shadow-[0_0_15px_rgba(239,68,68,0.5)] border border-red-400',
                                            };
                                        @endphp
                                        <span
                                            class="text-[9px] font-black {{ $statusClass }} px-3 py-1 rounded-full uppercase tracking-wider shadow-sm">
                                            {{ $report->status ?? 'Menunggu' }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6 text-right space-x-2 whitespace-nowrap">
                                        <a href="/admin/reports/{{ $report->id }}"
                                            class="inline-flex p-2.5 rounded-xl bg-blue-50 text-dpupr-blue hover:bg-dpupr-blue hover:text-white transition-all shadow-sm">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                        </a>
                                        <a href="{{ route('reports.blanko', $report) }}"
                                            class="inline-flex p-2.5 rounded-xl bg-yellow-50 text-dpupr-yellow hover:bg-dpupr-yellow hover:text-white transition-all shadow-sm">
                                            <i data-lucide="download" class="w-4 h-4"></i>
                                        </a>
                                        <form action="{{ route('reports.destroy', $report) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus laporan ini?')"
                                                class="p-2.5 rounded-xl bg-red-50 text-red-600 hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-20 text-center">
                                        <div class="flex flex-col items-center">
                                            <i data-lucide="inbox" class="w-12 h-12 text-gray-200 mb-4"></i>
                                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Belum ada data
                                                laporan yang masuk.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Footer Stats & Pagination -->
                <div
                    class="p-6 md:px-8 bg-gray-50/50 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center gap-6">
                    <div class="flex flex-col sm:flex-row items-center gap-4">
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Tampilkan:</span>
                            <select onchange="window.location.href = this.value"
                                class="bg-white border border-gray-200 rounded-lg text-[10px] font-black text-dpupr-blue px-2 py-1 outline-none focus:border-dpupr-yellow cursor-pointer">
                                @foreach([10, 20, 50, 100] as $size)
                                    <option value="{{ request()->fullUrlWithQuery(['per_page' => $size, 'page' => 1]) }}" {{ request('per_page') == $size ? 'selected' : '' }}>
                                        {{ $size }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="hidden sm:block w-px h-4 bg-gray-200 mx-2"></div>
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Total:
                            {{ $reports->total() }} Laporan Terdaftar</span>
                    </div>

                    <div class="w-full sm:w-auto">
                        {{ $reports->links('vendor.pagination.custom') }}
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function closeExportModal() {
            const modal = document.getElementById('export-modal');
            const startDate = document.getElementById('start_date_export');
            const endDate = document.getElementById('end_date_export');

            // Tutup Modal
            modal.classList.add('hidden');

            // Reset Nilai Tanggal ke Default (Kosong)
            if (startDate) startDate.value = '';
            if (endDate) endDate.value = '';
        }
    </script>
@endpush
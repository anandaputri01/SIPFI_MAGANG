<!-- Breadcrumbs & Header -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
    <div class="space-y-4">
        <a href="/admin/reports"
            class="inline-flex items-center gap-2 text-dpupr-yellow/60 hover:text-dpupr-yellow transition-all font-bold text-[10px] uppercase tracking-[0.3em]">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali ke Daftar Laporan
        </a>
        <div class="flex items-center gap-4">
            <div
                class="w-16 h-16 rounded-2xl bg-dpupr-yellow flex items-center justify-center shadow-lg shadow-dpupr-yellow/20">
                <span class="text-2xl font-black text-dpupr-blue">#{{ $report->id }}</span>
            </div>
            <div>
                <h1 class="text-3xl md:text-5xl font-black text-white uppercase tracking-tighter">Rincian <span
                        class="text-dpupr-yellow italic">Aduan</span></h1>
                <div class="flex items-center gap-3 mt-1">
                    @php
                        $statusColor = match($report->status) {
                            'Diproses' => 'bg-blue-500/10 border-blue-500/20 text-blue-400',
                            'Selesai' => 'bg-green-500/10 border-green-500/20 text-green-400',
                            'Selesai-Belum Terealisasi' => 'bg-amber-500/10 border-amber-500/20 text-amber-400',
                            default => 'bg-orange-500/10 border-orange-500/20 text-orange-400',
                        };
                    @endphp
                    <span
                        class="px-3 py-1 {{ $statusColor }} border text-[10px] font-black uppercase tracking-widest rounded-full">Status: {{ $report->status }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="flex gap-3">
        <form action="{{ route('reports.destroy', $report) }}" method="POST"
            onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan ini?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                class="px-6 py-3 bg-red-500/10 hover:bg-red-500/20 border border-red-500/20 rounded-2xl text-[10px] font-black uppercase tracking-widest text-red-400 transition-all">
                Hapus Laporan
            </button>
        </form>
        <button onclick="document.getElementById('update-modal').classList.remove('hidden')"
            class="px-8 py-3 bg-dpupr-yellow hover:bg-amber-400 rounded-2xl text-[10px] font-black uppercase tracking-widest text-dpupr-blue transition-all shadow-lg shadow-dpupr-yellow/20">
            Update Status
        </button>
    </div>
</div>

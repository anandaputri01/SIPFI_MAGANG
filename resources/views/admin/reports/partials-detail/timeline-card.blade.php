<!-- Log Status -->
<div class="bg-white/5 backdrop-blur-md rounded-[40px] p-10 border border-white/10">
    <h3
        class="text-sm font-black text-dpupr-yellow uppercase tracking-widest mb-8 flex items-center gap-2">
        <i data-lucide="history" class="w-5 h-5"></i>
        Linimasa Progres
    </h3>
    <div
        class="space-y-10 relative before:absolute before:left-2 before:top-2 before:bottom-2 before:w-px before:bg-white/10">
        
        <!-- Terdaftar -->
        <div class="relative pl-10 space-y-1">
            <div class="absolute left-0 top-1 w-4 h-4 rounded-full bg-orange-500 shadow-[0_0_15px_rgba(249,115,22,0.5)]"></div>
            <p class="text-xs font-black text-white uppercase tracking-tight">Laporan Terdaftar</p>
            <p class="text-[10px] font-bold text-blue-200/40">{{ $report->created_at->format('d M Y, H:i') }} WIB</p>
        </div>

        <!-- Diproses -->
        <div class="relative pl-10 space-y-1">
            <div class="absolute left-0 top-1 w-4 h-4 rounded-full {{ $report->tanggal_proses ? 'bg-blue-500 shadow-[0_0_15px_rgba(59,130,246,0.5)]' : 'bg-gray-700' }}"></div>
            <p class="text-xs font-black {{ $report->tanggal_proses ? 'text-white' : 'text-gray-500' }} uppercase tracking-tight">Tahap Pengerjaan</p>
            @if($report->tanggal_proses)
                <p class="text-[10px] font-bold text-blue-200/40 italic">Mulai: {{ date('d M Y', strtotime($report->tanggal_proses)) }}</p>
            @else
                <p class="text-[9px] font-bold text-gray-600 uppercase">Menunggu Antrian</p>
            @endif
        </div>

        <!-- Selesai -->
        <div class="relative pl-10 space-y-1">
            <div class="absolute left-0 top-1 w-4 h-4 rounded-full {{ $report->tanggal_selesai ? 'bg-green-500 shadow-[0_0_15px_rgba(34,197,94,0.5)]' : 'bg-gray-700' }}"></div>
            <p class="text-xs font-black {{ $report->tanggal_selesai ? 'text-white' : 'text-gray-500' }} uppercase tracking-tight">Perbaikan Selesai</p>
            @if($report->tanggal_selesai)
                <p class="text-[10px] font-bold text-blue-200/40 italic">Selesai: {{ date('d M Y', strtotime($report->tanggal_selesai)) }}</p>
            @else
                <p class="text-[9px] font-bold text-gray-600 uppercase">Belum Selesai</p>
            @endif
        </div>
    </div>
</div>

<!-- Reporter Card -->
<div class="bg-white rounded-[40px] shadow-2xl p-10 border-t-8 border-dpupr-blue">
    <h3
        class="text-sm font-black text-dpupr-blue uppercase tracking-widest mb-8 flex items-center gap-2">
        <i data-lucide="user-check" class="w-5 h-5"></i>
        Identitas Pemohon
    </h3>
    <div class="flex flex-col items-center text-center space-y-4">
        <div
            class="w-24 h-24 rounded-full bg-linear-to-tr from-dpupr-blue to-blue-600 flex items-center justify-center shadow-xl mb-2">
            <span
                class="text-3xl font-black text-white uppercase">{{ strtoupper(substr($report->nama_pemohon, 0, 1)) }}{{ strlen($report->nama_pemohon) > 1 ? strtoupper(substr(explode(' ', $report->nama_pemohon)[count(explode(' ', $report->nama_pemohon)) - 1], 0, 1)) : '' }}</span>
        </div>
        <div>
            <h4 class="text-2xl font-black text-dpupr-blue uppercase tracking-tighter">
                {{ $report->nama_pemohon }}
            </h4>
            <p class="text-xs font-bold text-gray-400 tracking-widest uppercase mt-1">NIP.
                {{ $report->nip }}
            </p>
        </div>
        <div class="w-full h-px bg-gray-100 my-4"></div>
        <div class="w-full space-y-5 text-left">
            <div class="space-y-1">
                <span class="text-[9px] font-black text-gray-300 uppercase tracking-[0.2em]">Unit
                    Kerja</span>
                <div class="flex items-center gap-3 text-dpupr-blue/80">
                    <i data-lucide="building-2" class="w-4 h-4 text-dpupr-yellow"></i>
                    <span
                        class="text-xs font-black uppercase tracking-tight">{{ $report->unit_kerja }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main details card -->
<div
    class="bg-white rounded-[40px] shadow-2xl overflow-hidden animate-in fade-in slide-in-from-left duration-700">
    <div class="bg-amber-50 p-8 md:p-10 border-b-4 border-dpupr-yellow">
        <h3 class="text-xl font-black text-dpupr-blue uppercase tracking-tight flex items-center gap-3">
            <i data-lucide="info" class="w-6 h-6"></i>
            Informasi Kerusakan Fasilitas
        </h3>
    </div>
    <div class="p-8 md:p-12 space-y-10">
        <!-- Items Grid -->
        <div class="grid md:grid-cols-2 gap-10">
            <div class="space-y-1">
                <span
                    class="text-[10px] font-black text-gray-400 uppercase tracking-widest leading-none">ID
                    Laporan</span>
                <p class="text-lg font-black text-dpupr-blue">#{{ $report->id }}</p>
            </div>
            <div class="space-y-1">
                <span
                    class="text-[10px] font-black text-gray-400 uppercase tracking-widest leading-none">Tanggal Lapor</span>
                <p class="text-lg font-black text-dpupr-blue uppercase">
                    {{ $report->tanggal_laporan ? date('d M Y', strtotime($report->tanggal_laporan)) : $report->created_at->format('d M Y') }},
                    {{ $report->created_at->format('H:i') }} WIB
                </p>
            </div>
            <div class="space-y-1">
                <span
                    class="text-[10px] font-black text-gray-400 uppercase tracking-widest leading-none">Nama
                    Barang</span>
                <p class="text-lg font-black text-dpupr-blue uppercase">{{ $report->nama_barang }}</p>
            </div>
            <div class="space-y-1">
                <span
                    class="text-[10px] font-black text-gray-400 uppercase tracking-widest leading-none">Jenis
                    Perbaikan</span>
                <p class="text-lg font-black text-dpupr-blue uppercase">{{ $report->jenis_perbaikan }}</p>
            </div>
            <div class="space-y-1">
                <span
                    class="text-[10px] font-black text-gray-400 uppercase tracking-widest leading-none">Lokasi
                    / Ruang</span>
                <p class="text-lg font-black text-dpupr-blue italic uppercase">{{ $report->lokasi_ruang }}</p>
            </div>
        </div>

        @if($report->status == 'Selesai-Belum Terealisasi' && $report->keterangan_status)
        <div class="space-y-2">
            <span class="text-[10px] font-black text-amber-600 uppercase tracking-widest">Catatan Status (Belum Terealisasi)</span>
            <div class="p-6 bg-amber-50 rounded-[30px] border border-amber-100 font-bold text-amber-800 text-sm leading-relaxed uppercase">
                "{{ $report->keterangan_status }}"
            </div>
        </div>
        @endif

        <div class="space-y-2">
            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Keterangan
                Kerusakan</span>
            <div
                class="p-8 bg-gray-50 rounded-[30px] border border-gray-100 italic font-bold text-dpupr-blue/80 text-base leading-relaxed uppercase">
                "{{ $report->keterangan ?? '-' }}"
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-10">
            <div class="space-y-4">
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Foto Sebelum Perbaikan</span>
                <div class="aspect-video rounded-[30px] overflow-hidden border-4 border-gray-50 shadow-inner group relative {{ $report->foto ? 'cursor-zoom-in' : '' }}"
                    @if($report->foto) @click="lightbox = true; imgUrl = '{{ Storage::url($report->foto) }}'" @endif>
                    @if($report->foto)
                        <img src="{{ Storage::url($report->foto) }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div
                            class="absolute inset-0 bg-dpupr-blue/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <i data-lucide="maximize-2" class="text-white w-10 h-10"></i>
                        </div>
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center bg-gray-50">
                            <i data-lucide="image-off" class="w-10 h-10 text-gray-200 mb-2"></i>
                            <p class="text-[9px] font-black text-gray-300 uppercase tracking-widest">Belum ada foto</p>
                        </div>
                    @endif
                </div>
            </div>
            <div class="space-y-4">
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Foto Setelah Perbaikan</span>
                <div class="aspect-video rounded-[30px] overflow-hidden border-4 border-green-50 shadow-inner group relative {{ $report->foto_after ? 'cursor-zoom-in' : '' }}"
                    @if($report->foto_after) @click="lightbox = true; imgUrl = '{{ Storage::url($report->foto_after) }}'" @endif>
                    @if($report->foto_after)
                        <img src="{{ Storage::url($report->foto_after) }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div
                            class="absolute inset-0 bg-green-600/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <i data-lucide="maximize-2" class="text-white w-10 h-10"></i>
                        </div>
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center bg-gray-50">
                            <i data-lucide="hammer" class="w-10 h-10 text-gray-200 mb-2 animate-pulse"></i>
                            <p class="text-[9px] font-black text-gray-300 uppercase tracking-widest">Belum diperbaiki</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

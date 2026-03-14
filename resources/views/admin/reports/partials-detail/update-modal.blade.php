<!-- Modal Update Status -->
<div id="update-modal" class="hidden fixed inset-0 z-[100] flex items-center justify-center px-6">
    <div class="absolute inset-0 bg-dpupr-blue-dark/80 backdrop-blur-md" onclick="document.getElementById('update-modal').classList.add('hidden')"></div>
    <div class="bg-white w-full max-w-xl rounded-[40px] shadow-2xl relative z-10 overflow-hidden animate-in zoom-in duration-300">
        <div class="bg-dpupr-yellow p-8 flex justify-between items-center">
            <h3 class="text-xl font-black text-dpupr-blue uppercase tracking-tight">Update Status Perbaikan</h3>
            <button onclick="document.getElementById('update-modal').classList.add('hidden')" class="text-dpupr-blue hover:scale-110 transition-transform">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        <form action="{{ route('reports.update-status', $report->id) }}" method="POST" enctype="multipart/form-data" class="p-10 space-y-8">
            @csrf
            @method('PATCH')
            
            <div class="space-y-6">
                <!-- Status -->
                <div class="space-y-3">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-2">Status Laporan</label>
                    <select name="status" id="status-select" onchange="toggleKeteranganField()" class="w-full bg-gray-50 border-2 border-transparent focus:border-dpupr-yellow rounded-2xl p-4 text-xs font-bold text-dpupr-blue outline-none transition-all">
                        <option value="Menunggu" {{ $report->status == 'Menunggu' ? 'selected' : '' }}>MENUNGGU</option>
                        <option value="Diproses" {{ $report->status == 'Diproses' ? 'selected' : '' }}>DIPROSES</option>
                        <option value="Selesai" {{ $report->status == 'Selesai' ? 'selected' : '' }}>SELESAI</option>
                        <option value="Selesai-Belum Terealisasi" {{ $report->status == 'Selesai-Belum Terealisasi' ? 'selected' : '' }}>SELESAI-BELUM TEREALISASI</option>
                    </select>
                </div>

                <!-- Keterangan Status (Hidden by default, shown if Selesai-Belum Terealisasi) -->
                <div id="keterangan-status-container" class="{{ $report->status == 'Selesai-Belum Terealisasi' ? '' : 'hidden' }} space-y-3">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-2">Keterangan / Alasan Belum Terealisasi</label>
                    <textarea name="keterangan_status" placeholder="Masukkan alasan atau keterangan mengapa laporan belum dapat direalisasikan..." class="w-full bg-gray-50 border-2 border-transparent focus:border-dpupr-yellow rounded-2xl p-4 text-xs font-bold text-dpupr-blue outline-none transition-all h-32 resize-none">{{ $report->keterangan_status }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <!-- Tgl Proses -->
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-2">Tanggal Mulai</label>
                        <input type="date" name="tanggal_proses" value="{{ $report->tanggal_proses }}" class="w-full bg-gray-50 border-2 border-transparent focus:border-dpupr-yellow rounded-2xl p-4 text-xs font-bold text-dpupr-blue outline-none transition-all">
                    </div>
                    <!-- Tgl Selesai -->
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-2">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" value="{{ $report->tanggal_selesai }}" class="w-full bg-gray-50 border-2 border-transparent focus:border-dpupr-yellow rounded-2xl p-4 text-xs font-bold text-dpupr-blue outline-none transition-all">
                    </div>
                </div>

                <!-- Foto After -->
                <div class="space-y-3">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-2">Foto Sesudah Perbaikan</label>
                    <div class="relative">
                        <input type="file" name="foto_after" class="hidden" id="after-photo-input">
                        <button type="button" onclick="document.getElementById('after-photo-input').click()" class="w-full bg-gray-50 border-2 border-dashed border-gray-200 hover:border-dpupr-yellow rounded-2xl p-8 flex flex-col items-center gap-2 transition-all group">
                            <i data-lucide="camera" class="w-8 h-8 text-gray-300 group-hover:text-dpupr-yellow transition-colors"></i>
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest" id="after-photo-label">Klik untuk unggah foto sesudah (Opsional)</span>
                        </button>
                        <script>
                            document.getElementById('after-photo-input').addEventListener('change', function(e) {
                                const label = document.getElementById('after-photo-label');
                                if (this.files && this.files.length > 0) {
                                    label.textContent = "TERPILIH: " + this.files[0].name.toUpperCase();
                                    label.classList.remove('text-gray-400');
                                    label.classList.add('text-dpupr-blue');
                                }
                            });
                        </script>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-dpupr-blue hover:bg-blue-900 text-white py-5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-blue-900/20 transition-all active:scale-95">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>

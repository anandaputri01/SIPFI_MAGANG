@extends('layouts.admin')

@section('title', 'Detail Laporan #' . $report->id . ' - SIPFI')

@section('content')
    <!-- Report Detail Section -->
    <section class="min-h-screen pt-32 pb-20 bg-dpupr-blue-dark relative overflow-hidden" 
        x-data="{ lightbox: false, imgUrl: '' }">
        <div class="container mx-auto px-6 relative z-10">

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

            @if(session('success'))
            <div class="mb-8 p-4 bg-green-500/20 border border-green-500/40 rounded-2xl text-green-400 font-bold text-xs uppercase tracking-widest text-center animate-bounce">
                {{ session('success') }}
            </div>
            @endif

            @if($errors->any())
            <div class="mb-8 p-6 bg-red-50 border-l-4 border-red-500 rounded-xl">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-10 h-10 bg-red-500 rounded-full flex items-center justify-center shadow-lg">
                        <i data-lucide="alert-circle" class="text-white w-6 h-6"></i>
                    </div>
                    <div>
                        <h4 class="text-red-800 font-black uppercase tracking-tight">Terjadi Kesalahan!</h4>
                        <p class="text-red-700 text-xs font-bold opacity-80 uppercase tracking-widest">Harap periksa kembali inputan Anda.</p>
                    </div>
                </div>
                <ul class="space-y-2 mt-4 border-t border-red-100 pt-4">
                    @foreach ($errors->all() as $error)
                        <li class="text-[10px] font-bold text-red-600 uppercase tracking-widest pl-8 relative before:absolute before:left-3 before:top-1.5 before:w-1.5 before:h-1.5 before:bg-red-500 before:rounded-full">
                            {{ $error }}
                        </li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column: Report Info -->
                <div class="lg:col-span-2 space-y-8">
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
                </div>

                <!-- Right Column: Reporter -->
                <div class="space-y-8 animate-in fade-in slide-in-from-right duration-700 delay-200">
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
                                            class="text-xs font-black uppercase tracking-tight uppercase">{{ $report->unit_kerja }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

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
                </div>
            </div>

        </div>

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
                            <select name="status" class="w-full bg-gray-50 border-2 border-transparent focus:border-dpupr-yellow rounded-2xl p-4 text-xs font-bold text-dpupr-blue outline-none transition-all">
                                <option value="Menunggu" {{ $report->status == 'Menunggu' ? 'selected' : '' }}>MENUNGGU</option>
                                <option value="Diproses" {{ $report->status == 'Diproses' ? 'selected' : '' }}>DIPROSES</option>
                                <option value="Selesai" {{ $report->status == 'Selesai' ? 'selected' : '' }}>SELESAI</option>
                            </select>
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

        <!-- Lightbox Modal -->
        <div x-show="lightbox" 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[200] flex items-center justify-center p-4 md:p-10"
            style="display: none;">
            
            <div class="absolute inset-0 bg-dpupr-blue-dark/95 backdrop-blur-xl" @click="lightbox = false"></div>
            
            <!-- Close Button Fixed to Screen -->
            <button @click="lightbox = false" class="fixed top-8 right-8 text-white hover:text-dpupr-yellow transition-all z-[250] hover:scale-110 active:scale-95 group">
                <i data-lucide="x" class="w-12 h-12 group-hover:rotate-90 transition-transform duration-300"></i>
            </button>

            <div class="relative max-w-7xl w-full h-full flex flex-col items-center justify-center" @click="lightbox = false">
                <img :src="imgUrl" 
                    x-transition:enter="transition ease-out duration-500 delay-100"
                    x-transition:enter-start="opacity-0 scale-90"
                    x-transition:enter-end="opacity-100 scale-100"
                    class="max-w-full max-h-full object-contain rounded-2xl shadow-2xl border-4 border-white/10"
                    @click.stop>
                
                <div class="mt-6 flex gap-4">
                    <a :href="imgUrl" download class="px-8 py-3 bg-dpupr-yellow text-dpupr-blue font-black uppercase tracking-widest rounded-2xl shadow-xl hover:-translate-y-1 transition-all flex items-center gap-2" @click.stop>
                        <i data-lucide="download" class="w-5 h-5"></i> Simpan Foto
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
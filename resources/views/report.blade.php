@extends('layouts.app')

@section('title', 'Form Pelaporan - SIPFI DPUPR JAWA TENGAH')

@section('content')
    <!-- Form Section -->
    <section class="pt-40 pb-24 bg-dpupr-blue-dark min-h-screen">
        <div class="container mx-auto px-6 max-w-4xl">
            <div
                class="bg-amber-50 p-8 md:p-12 rounded-t-[40px] text-dpupr-blue relative overflow-hidden shadow-2xl border-t-8 border-dpupr-yellow">
                <div class="relative z-10">
                    <h2 class="text-3xl md:text-5xl font-black uppercase tracking-tight mb-2">Formulir Pelaporan</h2>
                    <p class="text-dpupr-blue/70 font-bold uppercase tracking-widest text-[10px]">Layanan Pemeliharaan
                        Internal DPUPR</p>
                </div>
            </div>

            @if(session('success'))
                <div
                    class="bg-green-50 border-l-4 border-green-500 p-6 rounded-xl mb-6 animate-in fade-in slide-in-from-top-4 duration-500">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center shadow-lg">
                            <i data-lucide="check" class="text-white w-6 h-6"></i>
                        </div>
                        <div>
                            <h4 class="text-green-800 font-bold uppercase tracking-tight">Berhasil!</h4>
                            <p class="text-green-700 text-sm font-bold opacity-80 uppercase tracking-widest text-[9px]">
                                {{ session('success') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-6 rounded-xl mb-6">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-red-500 rounded-full flex items-center justify-center shadow-lg">
                            <i data-lucide="alert-circle" class="text-white w-6 h-6"></i>
                        </div>
                        <div>
                            <h4 class="text-red-800 font-bold uppercase tracking-tight">Terjadi Kesalahan!</h4>
                            <p class="text-red-700 text-sm font-bold opacity-80 uppercase tracking-widest text-[9px]">Harap
                                periksa kembali inputan Anda.</p>
                        </div>
                    </div>
                    <ul class="mt-4 space-y-1 pl-14">
                        @foreach ($errors->all() as $error)
                            <li class="text-[9px] font-bold text-red-600 uppercase tracking-widest italic">• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/lapor" method="POST" enctype="multipart/form-data" autocomplete="off"
                class="bg-white p-8 md:p-12 rounded-b-[40px] shadow-2xl space-y-10 relative" x-data="{
                                                                imageUrl: null,
                                                                pegawai: @js($pegawai),
                                                                barang: @js($barang),
                                                                search: '{{ old('nama_pemohon', '') }}',
                                                                showSuggestions: false,
                                                                nip: '{{ old('nip', '') }}',
                                                                unit_kerja: '{{ old('unit_kerja', '') }}',

                                                                searchBarang: '{{ old('nama_barang', '') }}',
                                                                showBarangSuggestions: false,

                                                                get filteredPegawai() { if (this.search === '' || this.nip !== '') return []; return this.pegawai.filter(p => p.nama.toLowerCase().includes(this.search.toLowerCase())); },

                                                                get filteredBarang() { 
                                                                    if (this.searchBarang === '') return []; 
                                                                    // Sembunyikan saran jika input sudah sama persis dengan Nama (Merk) yang dipilih
                                                                    const isSelected = this.barang.some(b => {
                                                                        const full = (b.tipe_merk && b.tipe_merk !== '-') ? `${b.nama_barang} (${b.tipe_merk})` : b.nama_barang;
                                                                        return full === this.searchBarang;
                                                                    });
                                                                    if (isSelected) return [];
                                                                    return this.barang.filter(b => b.nama_barang.toLowerCase().includes(this.searchBarang.toLowerCase())); 
                                                                },

                                                                selectPegawai(p) { this.search = p.nama; this.nip = p.nip; this.unit_kerja = p.unit_kerja; this.showSuggestions = false; },

                                                                selectBarang(b) { 
                                                                    this.searchBarang = (b.tipe_merk && b.tipe_merk !== '-') ? `${b.nama_barang} (${b.tipe_merk})` : b.nama_barang; 
                                                                    this.showBarangSuggestions = false; 
                                                                },

                                                                clearFields() { 
                                                                    // Hanya clear jika user menghapus seluruh nama
                                                                    if(this.search === '') { this.nip = ''; this.unit_kerja = ''; }
                                                                },
                                                                fileChosen(event) {
                                                                    const file = event.target.files[0];
                                                                    if (!file) return;
                                                                    const reader = new FileReader();
                                                                    reader.onload = (e) => { 
                                                                        this.imageUrl = e.target.result; 
                                                                        setTimeout(() => {
                                                                            lucide.createIcons();
                                                                        }, 10); 
                                                                    };
                                                                    reader.readAsDataURL(file);
                                                                },
                                                                clearFile() {
                                                                    this.imageUrl = null;
                                                                    this.$refs.fotoInput.value = '';
                                                                }
                                                            }">
                @csrf
                <!-- Section 1: Data Diri -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-dpupr-blue/5 flex items-center justify-center shadow-sm">
                            <i data-lucide="user" class="w-5 h-5 text-dpupr-blue"></i>
                        </div>
                        <h3
                            class="text-lg font-black text-dpupr-blue uppercase tracking-wider border-b-4 border-dpupr-yellow pb-1">
                            Informasi Pelapor</h3>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label
                                class="block text-[11px] font-black uppercase tracking-widest text-dpupr-blue/60 ml-1">Nama
                                Pemohon</label>
                            <div class="relative">
                                <input type="text" name="nama_pemohon" x-model="search"
                                    @input="showSuggestions = true; clearFields()"
                                    @focus="showSuggestions = (filteredPegawai.length > 0)"
                                    placeholder="Ketik nama untuk mencari..." required autocomplete="off"
                                    class="w-full px-5 py-4 border-2 border-gray-100 rounded-2xl focus:border-dpupr-yellow focus:ring-4 focus:ring-dpupr-yellow/10 transition-all outline-none bg-gray-50/50 text-dpupr-blue font-bold placeholder-gray-400">

                                <div class="absolute right-5 inset-y-0 flex items-center pointer-events-none">
                                    <i data-lucide="search" class="w-5 h-5 text-gray-300"></i>
                                </div>
                            </div>

                            <!-- Suggestions list -->
                            <div x-show="showSuggestions && filteredPegawai.length > 0"
                                class="absolute z-50 w-full mt-2 bg-white border-2 border-gray-100 rounded-3xl shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-200">
                                <div class="max-h-60 overflow-y-auto">
                                    <template x-for="p in filteredPegawai" :key="p.id">
                                        <div @click="selectPegawai(p)"
                                            class="px-6 py-4 hover:bg-dpupr-yellow/10 cursor-pointer transition-colors border-b border-gray-50 last:border-none text-left">
                                            <div class="font-bold text-dpupr-blue text-sm" x-text="p.nama"></div>
                                            <div class="text-[9px] text-gray-400 font-bold uppercase tracking-widest"
                                                x-text="'NIP: ' + p.nip"></div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label
                                class="block text-[11px] font-black uppercase tracking-widest text-dpupr-blue/60 ml-1">NIP</label>
                            <input type="text" name="nip" x-model="nip" placeholder="Ketik NIP ..." required
                                autocomplete="off"
                                class="w-full px-5 py-4 border-2 border-gray-100 rounded-2xl focus:border-dpupr-yellow focus:ring-4 focus:ring-dpupr-yellow/10 transition-all outline-none bg-gray-50/50 text-dpupr-blue font-bold placeholder-gray-400">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[11px] font-black uppercase tracking-widest text-dpupr-blue/60 ml-1">Unit
                            Kerja</label>
                        <input type="text" name="unit_kerja" x-model="unit_kerja" placeholder="Ketik Unit Kerja ..."
                            required autocomplete="off"
                            class="w-full px-5 py-4 border-2 border-gray-100 rounded-2xl focus:border-dpupr-yellow focus:ring-4 focus:ring-dpupr-yellow/10 transition-all outline-none bg-gray-50/50 text-dpupr-blue font-bold placeholder-gray-400">
                    </div>
                </div>

                <div class="h-px bg-linear-to-r from-transparent via-gray-100 to-transparent"></div>

                <!-- Section 2: Detail Fasilitas -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-dpupr-blue/5 flex items-center justify-center shadow-sm">
                            <i data-lucide="package" class="w-5 h-5 text-dpupr-blue"></i>
                        </div>
                        <h3
                            class="text-lg font-black text-dpupr-blue uppercase tracking-wider border-b-4 border-dpupr-yellow pb-1">
                            Detail Fasilitas</h3>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-2 relative" @click.away="showBarangSuggestions = false">
                            <label
                                class="block text-[11px] font-black uppercase tracking-widest text-dpupr-blue/60 ml-1">Nama
                                Barang</label>
                            <div class="relative">
                                <input type="text" name="nama_barang" x-model="searchBarang"
                                    @input="showBarangSuggestions = true"
                                    @focus="showBarangSuggestions = (filteredBarang.length > 0)"
                                    placeholder="Contoh: AC, Kursi, Lampu" required autocomplete="off"
                                    class="w-full px-5 py-4 border-2 border-gray-100 rounded-2xl focus:border-dpupr-yellow focus:ring-4 focus:ring-dpupr-yellow/10 transition-all outline-none bg-gray-50/50 text-dpupr-blue font-bold placeholder-gray-400">

                                <div class="absolute right-5 inset-y-0 flex items-center pointer-events-none">
                                    <i data-lucide="package" class="w-5 h-5 text-gray-300"></i>
                                </div>
                            </div>

                            <!-- Suggestions list for Barang -->
                            <div x-show="showBarangSuggestions && filteredBarang.length > 0"
                                class="absolute z-50 w-full mt-2 bg-white border-2 border-gray-100 rounded-3xl shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-200">
                                <div class="max-h-60 overflow-y-auto">
                                    <template x-for="b in filteredBarang" :key="b.id">
                                        <div @click="selectBarang(b)"
                                            class="px-6 py-4 hover:bg-dpupr-yellow/10 cursor-pointer transition-colors border-b border-gray-50 last:border-none text-left">
                                            <div class="font-bold text-dpupr-blue text-sm" x-text="b.nama_barang"></div>
                                            <div class="text-[9px] text-gray-400 font-bold uppercase tracking-widest"
                                                x-text="b.tipe_merk"></div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label
                                class="block text-[11px] font-black uppercase tracking-widest text-dpupr-blue/60 ml-1">Jenis
                                Perbaikan</label>
                            <input type="text" name="jenis_perbaikan" value="{{ old('jenis_perbaikan') }}"
                                placeholder="Contoh: Perbaikan AC, Ganti Lampu, dll" required autocomplete="off"
                                class="w-full px-5 py-4 border-2 border-gray-100 rounded-2xl focus:border-dpupr-yellow focus:ring-4 focus:ring-dpupr-yellow/10 transition-all outline-none bg-gray-50/50 text-dpupr-blue font-bold placeholder-gray-400">
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label
                                class="block text-[11px] font-black uppercase tracking-widest text-dpupr-blue/60 ml-1">Lokasi
                                / Ruang</label>
                            <div class="relative">
                                <input type="text" name="lokasi_ruang" value="{{ old('lokasi_ruang') }}"
                                    placeholder="Contoh: Ruang Rapat Lt. 2, Musholla" required autocomplete="off"
                                    class="w-full pl-5 pr-12 py-4 border-2 border-gray-100 rounded-2xl focus:border-dpupr-yellow focus:ring-4 focus:ring-dpupr-yellow/10 transition-all outline-none bg-gray-50/50 text-dpupr-blue font-bold placeholder-gray-400">
                                <i data-lucide="map-pin"
                                    class="absolute right-5 inset-y-0 my-auto w-5 h-5 text-gray-400"></i>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label
                            class="block text-[11px] font-black uppercase tracking-widest text-dpupr-blue/60 ml-1">Deskripsi</label>
                        <textarea name="keterangan"
                            placeholder="Jelaskan detail kerusakan agar kami mudah mengidentifikasi..." rows="4"
                            class="w-full px-5 py-4 border-2 border-gray-100 rounded-2xl focus:border-dpupr-yellow focus:ring-4 focus:ring-dpupr-yellow/10 transition-all outline-none bg-gray-50/50 text-dpupr-blue font-bold placeholder-gray-400 resize-none">{{ old('keterangan') }}</textarea>
                    </div>

                    <!-- Upload Foto -->
                    <div class="space-y-3">
                        <label class="block text-[11px] font-black uppercase tracking-widest text-dpupr-blue/60 ml-1">Foto
                            Kerusakan</label>
                        <div class="relative group">
                            <div
                                class="w-full border-2 border-dashed border-gray-200 group-hover:border-dpupr-yellow group-hover:bg-dpupr-yellow/5 rounded-3xl p-8 flex flex-col items-center justify-center transition-all cursor-pointer relative overflow-hidden min-h-[220px]">
                                <template x-if="!imageUrl">
                                    <div class="text-center group-hover:scale-105 transition-transform duration-300">
                                        <div
                                            class="bg-gray-50 p-4 rounded-2xl inline-block mb-3 shadow-sm border border-gray-100">
                                            <i data-lucide="upload-cloud" class="w-10 h-10 text-dpupr-blue"></i>
                                        </div>
                                        <p
                                            class="text-[10px] font-black text-gray-400 uppercase tracking-widest leading-none">
                                            Pilih berkas foto</p>
                                    </div>
                                </template>
                                <template x-if="imageUrl">
                                    <div
                                        class="relative w-full aspect-video rounded-3xl overflow-hidden animate-in zoom-in duration-300 shadow-lg z-20">
                                        <img :src="imageUrl" class="w-full h-full object-cover">
                                        <button @click.prevent="clearFile()"
                                            class="absolute top-4 right-4 bg-red-500 text-white p-2.5 rounded-xl hover:scale-110 transition-transform shadow-xl cursor-pointer pointer-events-auto z-30">
                                            <i data-lucide="x" class="w-5 h-5"></i>
                                        </button>
                                    </div>
                                </template>
                                <input type="file" name="foto" @change="fileChosen" x-ref="fotoInput"
                                    class="absolute inset-0 opacity-0 cursor-pointer z-10" accept="image/*">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-6">
                    <button type="submit"
                        class="group relative w-full bg-dpupr-blue text-white font-black uppercase tracking-widest py-6 rounded-[24px] shadow-2xl overflow-hidden active:scale-[0.98] transition-all hover:shadow-dpupr-blue/30">
                        <div
                            class="absolute inset-x-0 h-0 bottom-0 bg-dpupr-yellow transition-all duration-300 ease-out group-hover:h-full">
                        </div>
                        <span
                            class="relative z-10 text-xl group-hover:text-dpupr-blue flex items-center justify-center space-x-3 transition-colors duration-300">
                            <i data-lucide="check-circle" class="w-6 h-6"></i>
                            <span>Kirim Laporan</span>
                        </span>
                    </button>
                    <p class="text-center text-[10px] font-bold text-gray-400 mt-8 italic uppercase tracking-widest">
                        Laporan akan segera diproses secara teknis oleh tim DPUPR Jawa Tengah.
                    </p>
                </div>
            </form>

            <div class="mt-12 text-center">
                <a href="/"
                    class="inline-flex items-center space-x-2 text-gray-500 hover:text-dpupr-blue transition-colors font-medium">
                    <i data-lucide="arrow-left" class="w-5 h-5"></i>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function imagePreview() {
            return {
                imageUrl: null,
                fileChosen(event) {
                    const file = event.target.files[0];
                    if (!file) return;

                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.imageUrl = e.target.result;
                        setTimeout(() => lucide.createIcons(), 10);
                    };
                    reader.readAsDataURL(file);
                }
            }
        }
    </script>
@endpush
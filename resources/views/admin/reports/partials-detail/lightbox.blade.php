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

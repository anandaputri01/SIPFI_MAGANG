@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center gap-4">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span
                class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-gray-50 text-gray-300 cursor-not-allowed border border-gray-100 shadow-sm">
                <i data-lucide="chevron-left" class="w-5 h-5"></i>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white text-dpupr-blue border border-gray-100 shadow-sm hover:bg-dpupr-blue hover:text-white transition-all duration-300 active:scale-95 group">
                <i data-lucide="chevron-left" class="w-5 h-5 group-hover:-translate-x-0.5 transition-transform"></i>
            </a>
        @endif

        {{-- Page Info Display --}}
        <div class="flex items-center gap-3">
            <div class="bg-white border border-gray-100 px-4 py-2 rounded-xl shadow-sm flex items-center gap-2">
                <span
                    class="text-xs font-black text-dpupr-blue bg-blue-50 w-6 h-6 flex items-center justify-center rounded-lg shadow-inner">
                    {{ $paginator->currentPage() }}
                </span>
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">dari</span>
                <span class="text-xs font-black text-dpupr-blue">
                    {{ $paginator->lastPage() }}
                </span>
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Halaman</span>
            </div>
        </div>

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white text-dpupr-blue border border-gray-100 shadow-sm hover:bg-dpupr-blue hover:text-white transition-all duration-300 active:scale-95 group">
                <i data-lucide="chevron-right" class="w-5 h-5 group-hover:translate-x-0.5 transition-transform"></i>
            </a>
        @else
            <span
                class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-gray-50 text-gray-300 cursor-not-allowed border border-gray-100 shadow-sm">
                <i data-lucide="chevron-right" class="w-5 h-5"></i>
            </span>
        @endif
    </nav>
@endif
@if (session('success'))
    <div class="mb-8 p-4 bg-green-500/20 border border-green-500/40 rounded-2xl text-green-400 font-bold text-xs uppercase tracking-widest text-center animate-bounce">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-8 p-4 bg-red-500/20 border border-red-500/40 rounded-2xl text-red-400 font-bold text-xs uppercase tracking-widest text-center">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-8 p-6 bg-red-500/10 border border-red-500/20 rounded-2xl">
        <ul class="space-y-1 text-center">
            @foreach ($errors->all() as $error)
                <li class="text-[10px] font-bold text-red-400 uppercase tracking-widest leading-relaxed">
                    • {{ $error }}
                </li>
            @endforeach
        </ul>
    </div>
@endif

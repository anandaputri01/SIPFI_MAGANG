@extends('layouts.app')

@section('title', 'Login Admin - SIPFI')

@section('content')
    <!-- Login Section -->
    <section
        class="min-h-screen flex items-center justify-center pt-40 pb-12 overflow-hidden relative bg-dpupr-blue-dark text-white">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/background_login.png') }}" alt="Background" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-dpupr-blue-dark/80 backdrop-blur-[2px]"></div>
        </div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-md mx-auto w-full">
                <!-- LOGIN CARD -->
                <div
                    class="bg-white rounded-[40px] shadow-[0_40px_80px_-20px_rgba(0,0,0,0.6)] overflow-hidden relative animate-in zoom-in duration-500 delay-100">
                    <!-- Soft Yellow Header inside card -->
                    <div class="bg-amber-50 p-8 border-b-4 border-dpupr-yellow relative overflow-hidden">
                        <div class="relative z-10 flex items-center gap-4">
                            <div class="w-12 h-12 bg-dpupr-blue rounded-2xl flex items-center justify-center shadow-lg">
                                <i data-lucide="shield-check" class="text-dpupr-yellow w-7 h-7"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-dpupr-blue uppercase tracking-tight">Otentikasi</h3>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-none">Akses
                                    Dashboard Internal</p>
                            </div>
                        </div>
                    </div>

                    <!-- LOGIN FORM BODY -->
                    <div class="p-10 md:p-12">
                        <form method="POST" action="/login" class="space-y-8" autocomplete="off">
                            @csrf

                            @if($errors->any())
                                <div class="bg-red-50 text-red-600 p-4 rounded-xl text-sm font-bold">
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            <!-- Username -->
                            <div class="space-y-3">
                                <label
                                    class="block text-[11px] font-black uppercase tracking-[0.2em] text-dpupr-blue/60 ml-1">Username
                                </label>
                                <div class="relative group">
                                    <div
                                        class="absolute left-5 inset-y-0 my-auto h-fit text-gray-300 group-focus-within:text-dpupr-blue transition-colors">
                                        <i data-lucide="user" class="w-5 h-5"></i>
                                    </div>
                                    <input type="text" name="username" value="{{ old('username') }}"
                                        placeholder="Masukkan Username" required
                                        class="block w-full bg-gray-50 border-2 border-transparent rounded-2xl py-5 pl-14 pr-6 text-dpupr-blue font-bold placeholder-gray-300 focus:bg-white focus:border-dpupr-yellow focus:ring-4 focus:ring-dpupr-yellow/10 transition-all duration-300 shadow-sm">
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="space-y-3">
                                <label
                                    class="block text-[11px] font-black uppercase tracking-[0.2em] text-dpupr-blue/60 ml-1">Password</label>
                                <div class="relative group" x-data="{ show: false }">
                                    <div
                                        class="absolute left-5 inset-y-0 my-auto h-fit text-gray-300 group-focus-within:text-dpupr-blue transition-colors">
                                        <i data-lucide="lock" class="w-5 h-5"></i>
                                    </div>
                                    <input :type="show ? 'text' : 'password'" name="password" placeholder="••••••••"
                                        required
                                        class="block w-full bg-gray-50 border-2 border-transparent rounded-2xl py-5 pl-14 pr-16 text-dpupr-blue font-bold placeholder-gray-300 focus:bg-white focus:border-dpupr-yellow focus:ring-4 focus:ring-dpupr-yellow/10 transition-all duration-300 shadow-sm">

                                    <button type="button" @click="show = !show"
                                        class="absolute right-5 inset-y-0 my-auto h-fit p-2 text-gray-400 hover:text-dpupr-blue transition-colors outline-none">
                                        <!-- Eye Icon (Show) -->
                                        <i data-lucide="eye" x-show="!show" class="w-5 h-5"></i>
                                        <!-- Eye Off Icon (Hide) -->
                                        <i data-lucide="eye-off" x-show="show" class="w-5 h-5" x-cloak></i>
                                    </button>
                                </div>

                            </div>

                            <!-- Submit Button -->
                            <div class="pt-4">
                                <button type="submit"
                                    class="group relative w-full bg-dpupr-blue text-white font-black uppercase tracking-[0.2em] py-6 rounded-2xl shadow-2xl overflow-hidden active:scale-[0.98] transition-all hover:shadow-dpupr-blue/30 focus:outline-none focus:ring-4 focus:ring-dpupr-blue/20">
                                    <div
                                        class="absolute inset-x-0 h-0 bottom-0 bg-dpupr-yellow transition-all duration-300 ease-out group-hover:h-full">
                                    </div>
                                    <span
                                        class="relative z-10 text-base group-hover:text-dpupr-blue flex items-center justify-center gap-3 transition-colors duration-300">
                                        MASUK KE DASHBOARD
                                        <i data-lucide="arrow-right"
                                            class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                                    </span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Back Link -->
                <div class="mt-8 text-center">
                    <a href="/"
                        class="inline-flex items-center gap-2 text-white/40 hover:text-dpupr-yellow transition-all font-bold text-[10px] uppercase tracking-[0.3em]">
                        <i data-lucide="chevron-left" class="w-4 h-4"></i>
                        Kembali ke Halaman Publik
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
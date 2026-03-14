@extends('layouts.admin')

@section('title', 'Ganti Password - SIPFI')

@section('content')
    <section class="min-h-screen pt-32 pb-20 bg-dpupr-blue-dark relative overflow-hidden">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/background_login.png') }}" alt="Background" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-dpupr-blue-dark/80 backdrop-blur-[2px]"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <!-- Header -->
            <div class="max-w-xl mx-auto mb-12 text-center space-y-4">
                <div
                    class="inline-flex items-center space-x-2 bg-dpupr-yellow/10 px-4 py-2 rounded-full border border-dpupr-yellow/20 backdrop-blur-sm">
                    <i data-lucide="key-round" class="w-4 h-4 text-dpupr-yellow"></i>
                    <span class="text-[10px] font-bold text-dpupr-yellow uppercase tracking-[0.2em]">Security
                        Settings</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-black text-white uppercase tracking-tighter">Ganti <span
                        class="text-dpupr-yellow italic">Password</span></h1>
                <p class="text-blue-100/60 font-medium">Pastikan password Anda kuat untuk menjaga keamanan akun admin.</p>
            </div>

            <div class="max-w-xl mx-auto">
                @if (session('success'))
                    <div
                        class="mb-6 p-4 bg-green-500/20 border border-green-500/40 rounded-2xl text-green-400 font-bold text-xs uppercase tracking-widest text-center animate-bounce">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 p-6 bg-red-500/10 border border-red-500/20 rounded-2xl">
                        <ul class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <li class="text-[10px] font-bold text-red-400 uppercase tracking-widest">
                                    • {{ $error }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="bg-white rounded-[40px] shadow-2xl overflow-hidden animate-in fade-in slide-in-from-bottom duration-700">
                    <form action="{{ route('password.update') }}" method="POST" class="p-8 md:p-12 space-y-8">
                        @csrf
                        @method('PATCH')

                        <div class="space-y-6">
                            <!-- Password Lama -->
                            <div class="space-y-3">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-2">Password Saat Ini</label>
                                <div class="relative group" x-data="{ show: false }">
                                    <i data-lucide="lock" class="absolute left-4 inset-y-0 my-auto w-4 h-4 text-gray-400 group-focus-within:text-dpupr-yellow transition-colors"></i>
                                    <input :type="show ? 'text' : 'password'" name="current_password" required
                                        class="w-full pl-11 pr-12 py-4 bg-gray-50 border-2 border-transparent focus:border-dpupr-yellow rounded-2xl text-sm font-bold text-dpupr-blue outline-none transition-all placeholder-gray-300"
                                        placeholder="••••••••">
                                    <button type="button" @click="show = !show" class="absolute right-4 inset-y-0 my-auto focus:outline-none">
                                        <i x-show="!show" data-lucide="eye" class="w-4 h-4 text-gray-400 hover:text-dpupr-blue"></i>
                                        <i x-show="show" data-lucide="eye-off" class="w-4 h-4 text-dpupr-blue"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Password Baru -->
                            <div class="space-y-3">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-2">Password Baru</label>
                                <div class="relative group" x-data="{ show: false }">
                                    <i data-lucide="shield-check" class="absolute left-4 inset-y-0 my-auto w-4 h-4 text-gray-400 group-focus-within:text-dpupr-yellow transition-colors"></i>
                                    <input :type="show ? 'text' : 'password'" name="password" required
                                        class="w-full pl-11 pr-12 py-4 bg-gray-50 border-2 border-transparent focus:border-dpupr-yellow rounded-2xl text-sm font-bold text-dpupr-blue outline-none transition-all placeholder-gray-300"
                                        placeholder="••••••••">
                                    <button type="button" @click="show = !show" class="absolute right-4 inset-y-0 my-auto focus:outline-none">
                                        <i x-show="!show" data-lucide="eye" class="w-4 h-4 text-gray-400 hover:text-dpupr-blue"></i>
                                        <i x-show="show" data-lucide="eye-off" class="w-4 h-4 text-dpupr-blue"></i>
                                    </button>
                                </div>
                                <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest pl-2">Minimal 8 karakter campuran huruf & angka</p>
                            </div>

                            <!-- Konfirmasi Password -->
                            <div class="space-y-3">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-2">Konfirmasi Password Baru</label>
                                <div class="relative group" x-data="{ show: false }">
                                    <i data-lucide="shield-alert" class="absolute left-4 inset-y-0 my-auto w-4 h-4 text-gray-400 group-focus-within:text-dpupr-yellow transition-colors"></i>
                                    <input :type="show ? 'text' : 'password'" name="password_confirmation" required
                                        class="w-full pl-11 pr-12 py-4 bg-gray-50 border-2 border-transparent focus:border-dpupr-yellow rounded-2xl text-sm font-bold text-dpupr-blue outline-none transition-all placeholder-gray-300"
                                        placeholder="••••••••">
                                    <button type="button" @click="show = !show" class="absolute right-4 inset-y-0 my-auto focus:outline-none">
                                        <i x-show="!show" data-lucide="eye" class="w-4 h-4 text-gray-400 hover:text-dpupr-blue"></i>
                                        <i x-show="show" data-lucide="eye-off" class="w-4 h-4 text-dpupr-blue"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full bg-dpupr-blue hover:bg-blue-900 text-white py-5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-blue-900/20 transition-all active:scale-95 flex items-center justify-center gap-3">
                            <i data-lucide="save" class="w-5 h-5 text-dpupr-yellow"></i>
                            Perbarui Password
                        </button>
                    </form>
                </div>

                <div class="mt-8 flex justify-center">
                    <a href="/admin/dashboard" class="flex items-center gap-2 text-blue-100/40 hover:text-white transition-all font-bold text-[10px] uppercase tracking-widest">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

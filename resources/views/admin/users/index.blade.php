@extends('layouts.admin')

@section('title', 'Manajemen User - SIPFI')

@section('content')
    <section class="min-h-screen pt-32 pb-20 bg-dpupr-blue-dark relative overflow-hidden">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/background_login.png') }}" alt="Background" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-dpupr-blue-dark/80 backdrop-blur-[2px]"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-4xl mx-auto">
                <!-- Header Section -->
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                    <div class="space-y-2 text-center md:text-left">
                        <div
                            class="inline-flex items-center space-x-2 bg-dpupr-yellow/10 px-4 py-2 rounded-full border border-dpupr-yellow/20 backdrop-blur-sm">
                            <span class="flex h-2 w-2 rounded-full bg-dpupr-yellow animate-pulse"></span>
                            <span class="text-[10px] font-bold text-dpupr-yellow uppercase tracking-[0.2em]">Access Control</span>
                        </div>
                        <h1 class="text-4xl md:text-5xl font-black text-white uppercase tracking-tighter">Manajemen <span class="text-dpupr-yellow italic">User</span></h1>
                        <p class="text-blue-100/60 max-w-md font-medium">Kelola hak akses dan akun administrator sistem.</p>
                    </div>

                    <div class="flex items-center justify-center md:justify-end gap-3">
                        <button type="button" onclick="document.getElementById('add-user-modal').classList.remove('hidden')"
                            class="flex items-center gap-2 px-6 py-3 bg-dpupr-yellow hover:bg-amber-400 rounded-2xl text-xs font-black uppercase tracking-widest text-dpupr-blue transition-all shadow-lg shadow-dpupr-yellow/20 cursor-pointer">
                            <i data-lucide="user-plus" class="w-4 h-4"></i>
                            Tambah User
                        </button>
                    </div>
                </div>

                @include('components.flash-messages')

                <!-- Table Card Container -->
                <div class="bg-white rounded-[32px] shadow-2xl shadow-black/40 overflow-hidden border border-white/10 animate-in fade-in slide-in-from-bottom duration-1000">
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse">
                            <thead>
                                <tr class="bg-gray-50/50">
                                    <th class="px-8 py-6 text-left text-[10px] font-black text-dpupr-blue/40 uppercase tracking-widest border-b border-gray-100">USERNAME</th>
                                    <th class="px-8 py-6 text-left text-[10px] font-black text-dpupr-blue/40 uppercase tracking-widest border-b border-gray-100">ROLE</th>
                                    <th class="px-8 py-6 text-right text-[10px] font-black text-dpupr-blue/40 uppercase tracking-widest border-b border-gray-100">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 bg-white">
                                @foreach ($users as $user)
                                    <tr class="hover:bg-blue-50/30 transition-colors">
                                        <td class="px-8 py-6">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-full bg-dpupr-blue/5 flex items-center justify-center text-dpupr-blue font-black text-xs uppercase">
                                                    {{ substr($user->username, 0, 1) }}
                                                </div>
                                                <span class="text-xs font-black text-dpupr-blue uppercase tracking-tight">{{ $user->username }}</span>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            @php
                                                $roleClass = $user->role === 'super_admin' ? 'bg-dpupr-blue' : 'bg-gray-400';
                                                $roleLabel = $user->role === 'super_admin' ? 'Super Admin' : 'Admin';
                                            @endphp
                                            <span class="text-[9px] font-black text-white {{ $roleClass }} px-3 py-1 rounded-full uppercase tracking-wider shadow-sm">
                                                {{ $roleLabel }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-6 text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                 <button type="button"
                                                     onclick="showDetail('{{ $user->username }}', '{{ $user->role }}', '{{ $user->created_at->format('d M Y H:i') }}', '{{ $user->updated_at->format('d M Y H:i') }}')"
                                                     class="p-2.5 rounded-xl bg-amber-50 text-amber-600 hover:bg-dpupr-yellow hover:text-dpupr-blue transition-all shadow-sm">
                                                     <i data-lucide="eye" class="w-4 h-4"></i>
                                                 </button>
                                                  <button type="button"
                                                      onclick="editUser('{{ $user->id }}', '{{ $user->username }}', '{{ $user->role }}')"
                                                      class="p-2.5 rounded-xl bg-blue-50 text-blue-600 hover:bg-dpupr-blue hover:text-white transition-all shadow-sm">
                                                      <i data-lucide="edit-3" class="w-4 h-4"></i>
                                                  </button>
                                                  <button type="button"
                                                      onclick="resetUserPassword('{{ $user->id }}', '{{ $user->username }}')"
                                                      class="p-2.5 rounded-xl bg-green-50 text-green-600 hover:bg-green-600 hover:text-white transition-all shadow-sm"
                                                      title="Reset Password">
                                                      <i data-lucide="key-round" class="w-4 h-4"></i>
                                                  </button>
                                                @if ($user->id !== Auth::id())
                                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline"
                                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="p-2.5 rounded-xl bg-red-50 text-red-600 hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Modals --}}
    @include('admin.users.partials.add-modal')
    @include('admin.users.partials.edit-modal')
    @include('admin.users.partials.detail-modal')
    @include('admin.users.partials.reset-modal')

    @push('scripts')
        @include('admin.users.partials.scripts')
    @endpush
@endsection
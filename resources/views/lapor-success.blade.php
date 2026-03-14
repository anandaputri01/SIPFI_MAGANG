@extends('layouts.app')

@section('title', 'Laporan Berhasil - SIPFI')

@section('content')
    <div class="min-h-screen pt-32 pb-20 bg-dpupr-blue-dark">
        <div class="container mx-auto px-6 max-w-5xl">
            <div
                class="bg-white rounded-[32px] p-8 md:p-12 shadow-2xl relative overflow-hidden animate-in fade-in slide-in-from-bottom duration-700">
                <div class="text-center mb-8">
                    <div
                        class="w-20 h-20 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-6 animate-bounce">
                        <i data-lucide="check-circle" class="w-10 h-10"></i>
                    </div>
                    <h1 class="text-3xl md:text-4xl font-black text-dpupr-blue mb-2 tracking-tight">Laporan Berhasil
                        Terkirim!</h1>
                    <div
                        class="inline-flex items-center gap-2 bg-dpupr-blue text-white px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest mb-6 shadow-lg shadow-blue-900/20">
                        <i data-lucide="hash" class="w-3 h-3 text-dpupr-yellow"></i>
                        ID LAPORAN: #{{ $report->id }}
                    </div>

                    <div class="grid md:grid-cols-2 gap-4 max-w-2xl mx-auto mb-8">
                        <div class="bg-blue-50 border-2 border-blue-100 rounded-2xl p-4 flex items-center gap-4">
                            <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm shrink-0">
                                <i data-lucide="clock" class="w-6 h-6 text-dpupr-blue"></i>
                            </div>
                            <div class="text-left">
                                <p
                                    class="text-[10px] font-black text-dpupr-blue/40 uppercase tracking-widest leading-none mb-1">
                                    Estimasi Penanganan</p>
                                <p class="text-sm font-black text-dpupr-blue uppercase tracking-tight">Maksimal 7 x 24 Jam
                                </p>
                            </div>
                        </div>

                        <div class="bg-yellow-50 border-2 border-yellow-100 rounded-2xl p-4 flex items-center gap-4">
                            <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm shrink-0">
                                <i data-lucide="phone" class="w-6 h-6 text-dpupr-yellow"></i>
                            </div>
                            <div class="text-left">
                                <p
                                    class="text-[10px] font-black text-dpupr-yellow/60 uppercase tracking-widest leading-none mb-1">
                                    Contact Person</p>
                                <p class="text-sm font-black text-dpupr-blue uppercase tracking-tight">Subag :
                                    +62 823-2966-3480</p>
                            </div>
                        </div>
                    </div>

                    <p class="text-gray-500 font-medium mx-auto">Terima kasih atas laporan Anda. Berikut adalah pratinjau
                        laporan Anda.</p>
                </div>

                <div class="bg-gray-100/50 rounded-3xl p-4 sm:p-6 border border-gray-200 shadow-inner mb-10">
                    <div class="flex items-center gap-2 mb-4 px-2">
                        <i data-lucide="file-text" class="w-5 h-5 text-dpupr-yellow"></i>
                        <span class="font-bold text-dpupr-blue text-sm uppercase tracking-wider">Preview
                            Laporan</span>
                    </div>
                    <iframe src="{{ route('lapor.download', $report) }}#toolbar=0&navpanes=0&scrollbar=1&view=FitH"
                        class="w-full h-[400px] border border-gray-300 rounded-2xl shadow-sm bg-white"></iframe>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ url('/') }}"
                        class="px-8 py-4 bg-gray-100 hover:bg-gray-200 text-dpupr-blue font-black uppercase tracking-widest rounded-2xl transition-all flex items-center justify-center gap-2">
                        <i data-lucide="check" class="w-5 h-5"></i> Selesai
                    </a>
                    <a href="{{ route('lapor.download', $report) }}" target="_blank"
                        class="px-8 py-4 bg-dpupr-yellow hover:bg-[#e5b400] text-dpupr-blue font-black uppercase tracking-widest rounded-2xl transition-all shadow-xl shadow-dpupr-yellow/30 hover:-translate-y-1 flex items-center justify-center gap-2">
                        <i data-lucide="download" class="w-5 h-5"></i> Download PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
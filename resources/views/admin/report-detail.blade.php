@extends('layouts.admin')

@section('title', 'Detail Laporan #' . $report->id . ' - SIPFI')

@section('content')
    <!-- Report Detail Section -->
    <section class="min-h-screen pt-32 pb-20 bg-dpupr-blue-dark relative overflow-hidden" 
        x-data="{ lightbox: false, imgUrl: '' }">
        
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/background_login.png') }}" alt="Background" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-dpupr-blue-dark/80 backdrop-blur-[2px]"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10">

            @include('admin.reports.partials-detail.header')

            @include('components.flash-messages')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column: Report Info -->
                <div class="lg:col-span-2 space-y-8">
                    @include('admin.reports.partials-detail.info-card')
                </div>

                <!-- Right Column: Reporter & Timeline -->
                <div class="space-y-8 animate-in fade-in slide-in-from-right duration-700 delay-200">
                    @include('admin.reports.partials-detail.reporter-card')
                    @include('admin.reports.partials-detail.timeline-card')
                </div>
            </div>
        </div>

        @include('admin.reports.partials-detail.update-modal')
        @include('admin.reports.partials-detail.lightbox')

    </section>

    @push('scripts')
        @include('admin.reports.partials-detail.scripts')
    @endpush
@endsection
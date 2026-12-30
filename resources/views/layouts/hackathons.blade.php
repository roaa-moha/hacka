@extends('layouts.master')

@section('title', 'الشركات المنظمة')

@section('content')

<div class="min-h-screen bg-background font-sans text-text-primary">
    <x-hackathons.top-header />
    <main class="mx-auto w-full max-w-7xl px-4 py-7 sm:px-7 lg:px-8">
        @if(session('success'))
            <div class="mb-5 rounded-xl border border-success/20 bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-5 rounded-xl border border-error/20 bg-error/10 px-4 py-3 text-sm font-medium text-error">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
    <footer class="py-5 text-center text-xs text-text-secondary">© {{ date('Y') }} Hackathon Hub — جميع الحقوق محفوظة</footer>
    @stack('scripts')
</div>

@endsection

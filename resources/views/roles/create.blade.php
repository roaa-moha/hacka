@extends('layouts.master')

@section('title', 'إضافة دور')

@section('content')

    {{-- Page Header --}}
    <div class="mb-6">

        <a href="{{ route('roles.index') }}"
            class="mb-4 inline-flex items-center gap-2
            text-sm text-text-secondary hover:text-primary">

            <i data-lucide="arrow-right" class="size-4"></i>

            العودة إلى الأدوار والصلاحيات

        </a>

        <h2 class="text-2xl font-bold">
            إضافة دور جديد
        </h2>

        <p class="mt-1 text-sm text-text-secondary">
            إنشاء دور جديد وتحديد الصلاحيات الخاصة به.
        </p>

    </div>

    {{-- Create Form --}}
    <form method="POST" action="{{ route('roles.store') }}">

        @csrf

        @include('roles.partials.form', [
            'buttonText' => 'إضافة الدور',
        ])

    </form>

@endsection
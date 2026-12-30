@extends('layouts.master')

@section('title', 'تعديل دور')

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
            تعديل الدور
        </h2>

        <p class="mt-1 text-sm text-text-secondary">

            تعديل بيانات وصلاحيات الدور:

            <span class="font-bold text-primary">
                {{ $role->name }}
            </span>

        </p>

    </div>

    {{-- Edit Form --}}
    <form method="POST"
        action="{{ route('roles.update', $role) }}">

        @csrf
        @method('PUT')

        @include('roles.partials.form', [
            'buttonText' => 'حفظ التعديلات',
        ])

    </form>

@endsection
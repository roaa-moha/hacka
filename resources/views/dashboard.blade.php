@extends('layouts.master')

@section('title', 'لوحة التحكم')

@section('content')

    {{-- Breadcrumb --}}
    <div class="mb-6 flex items-center gap-2
        text-sm text-text-secondary">

        <i data-lucide="house" class="size-4"></i>

        <span>الرئيسية</span>

        <i data-lucide="chevron-left" class="size-4"></i>

        <span class="text-primary">
            لوحة التحكم
        </span>

    </div>

    {{-- Welcome Card --}}
    <div class="overflow-hidden rounded-2xl
        border border-border bg-surface shadow-sm">

        <div class="h-1 bg-linear-to-l
            from-accent via-primary to-secondary">
        </div>

        <div class="flex flex-wrap items-center
            justify-between gap-6 p-8">

            <div>

                <h2 class="mb-3 text-2xl font-bold">

                    مرحباً، {{ auth()->user()->name }}

                </h2>

                <p class="text-text-secondary">

                    أهلاً بك في لوحة التحكم الخاصة بمنصة
                    Hackathon Hub.

                </p>

                <p class="mt-2 text-sm text-text-secondary">

                    يمكنك إدارة النظام من خلال القائمة الجانبية.

                </p>

            </div>

            <img
                src="{{ asset('images/logo.png') }}"
                alt="Hackathon Hub"
                class="h-24 w-auto object-contain"
            >

        </div>

    </div>

@endsection
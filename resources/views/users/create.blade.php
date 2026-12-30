@extends('layouts.master')

@section('title', 'إضافة مستخدم')

@section('content')

    <div class="mb-6">

        <x-button
            :href="route('users.index')"
            variant="ghost"
            icon-start="arrow-right"
        >
            العودة إلى المستخدمين
        </x-button>

        <h2 class="mt-4 text-2xl font-bold">
            إضافة مستخدم جديد
        </h2>

        <p class="mt-1 text-sm text-text-secondary">
            أدخل بيانات المستخدم وحدد دوره في النظام.
        </p>

    </div>

    <form
        method="POST"
        action="{{ route('users.store') }}"
        enctype="multipart/form-data"
    >
        @csrf

        @include('users.partials.form', [
            'buttonText' => 'إضافة المستخدم',
        ])
    </form>

@endsection
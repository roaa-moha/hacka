@extends('layouts.master')

@section('title', 'تعديل مستخدم')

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
            تعديل المستخدم
        </h2>

        <p class="mt-1 text-sm text-text-secondary">
            تعديل بيانات {{ $user->name }} والدور المرتبط بحسابه.
        </p>

    </div>

    <form
        method="POST"
        action="{{ route('users.update', $user) }}"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        @include('users.partials.form', [
            'buttonText' => 'حفظ التعديلات',
        ])
    </form>

@endsection
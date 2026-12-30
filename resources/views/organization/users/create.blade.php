@extends('layouts.master')

@section('title', 'إضافة مستخدم')

@section('content')

<div class="mx-auto max-w-4xl">

    <div class="mb-6">

        <h2 class="text-2xl font-bold">
            إضافة مستخدم
        </h2>

        <p class="mt-1 text-text-secondary">
            إضافة مستخدم جديد أو ربط حساب موجود بجهتك
        </p>

    </div>

    <form
        method="POST"
        action="{{ route('organization-users.store') }}"
        enctype="multipart/form-data"
    >
        @csrf

        @include('organization.users.form', [
            'buttonText' => 'إضافة المستخدم',
        ])

    </form>

</div>

@endsection
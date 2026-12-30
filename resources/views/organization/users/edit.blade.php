@extends('layouts.master')

@section('title', 'تعديل مستخدم')

@section('content')

<div class="mx-auto max-w-4xl">

    <div class="mb-6">

        <h2 class="text-2xl font-bold">
            تعديل مستخدم
        </h2>

        <p class="mt-1 text-text-secondary">
            تعديل بيانات {{ $user->name }}
        </p>

    </div>

    <form
        method="POST"
        action="{{ route('organization-users.update', $user) }}"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        @include('organization.users.form', [
            'buttonText' => 'حفظ التغييرات',
        ])

    </form>

</div>

@endsection
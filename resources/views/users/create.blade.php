```blade
@extends('layouts.main_layout')

@section('title', 'إضافة موظف')

@section('breadcrumb')
    <div class="content-header">
        <div class="container-fluid">

            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">
                        المستخدمين
                    </h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}">
                                الرئيسية
                            </a>
                        </li>

                        <li class="breadcrumb-item active">
                            إضافة موظف
                        </li>

                    </ol>
                </div>

            </div>

        </div>
    </div>
@endsection


@section('content')

    <div class="col-md-12 mb-5">

        {{-- رسالة الخطأ العامة --}}
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif


        {{-- أخطاء التحقق --}}
        @if ($errors->any())
            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)
                        <li>
                            {{ $error }}
                        </li>
                    @endforeach

                </ul>

            </div>
        @endif


        <form
            action="{{ route('users.store') }}"
            method="POST"
            enctype="multipart/form-data"
            style="width: 80%; margin: 0 auto; background-color: white;"
        >

            @csrf


            <div class="card shadow-sm">

                <div class="card-body">


                    {{-- ========================================= --}}
                    {{-- الاسم --}}
                    {{-- ========================================= --}}

                    <h5 class="mb-3">
                        بيانات الموظف
                    </h5>


                    <div class="row">

                        {{-- الاسم الأول --}}
                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label for="fname">
                                    الاسم الأول
                                </label>

                                <input
                                    type="text"
                                    id="fname"
                                    name="fname"
                                    class="form-control @error('fname') is-invalid @enderror"
                                    value="{{ old('fname') }}"
                                    autofocus
                                >

                                @error('fname')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>


                        {{-- اسم الأب --}}
                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label for="sname">
                                    اسم الأب
                                </label>

                                <input
                                    type="text"
                                    id="sname"
                                    name="sname"
                                    class="form-control @error('sname') is-invalid @enderror"
                                    value="{{ old('sname') }}"
                                >

                                @error('sname')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>


                        {{-- اسم الجد --}}
                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label for="lname">
                                    اسم الجد
                                </label>

                                <input
                                    type="text"
                                    id="lname"
                                    name="lname"
                                    class="form-control @error('lname') is-invalid @enderror"
                                    value="{{ old('lname') }}"
                                >

                                @error('lname')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>


                        {{-- اسم العائلة --}}
                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label for="tname">
                                    اسم العائلة
                                </label>

                                <input
                                    type="text"
                                    id="tname"
                                    name="tname"
                                    class="form-control @error('tname') is-invalid @enderror"
                                    value="{{ old('tname') }}"
                                >

                                @error('tname')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                    </div>


                    {{-- ========================================= --}}
                    {{-- بيانات الدخول --}}
                    {{-- ========================================= --}}

                    <h5 class="mb-3 mt-4">
                        بيانات الدخول
                    </h5>


                    <div class="row">

                        {{-- اسم المستخدم --}}
                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label for="username">
                                    اسم المستخدم
                                </label>

                                <input
                                    type="text"
                                    id="username"
                                    name="username"
                                    class="form-control @error('username') is-invalid @enderror"
                                    value="{{ old('username') }}"
                                >

                                @error('username')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>


                        {{-- البريد الإلكتروني --}}
                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label for="email">
                                    البريد الإلكتروني
                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}"
                                >

                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>


                        {{-- الهاتف --}}
                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label for="phone">
                                    الهاتف
                                </label>

                                <input
                                    type="text"
                                    id="phone"
                                    name="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone') }}"
                                >

                                @error('phone')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>


                        {{-- حالة التفعيل --}}
                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label for="active">
                                    حالة التفعيل
                                </label>

                                <select
                                    id="active"
                                    name="active"
                                    class="form-control @error('active') is-invalid @enderror"
                                >

                                    <option value="">
                                        اختر الحالة
                                    </option>

                                    <option
                                        value="1"
                                        {{ old('active') == '1' ? 'selected' : '' }}
                                    >
                                        مفعل
                                    </option>

                                    <option
                                        value="0"
                                        {{ old('active') == '0' ? 'selected' : '' }}
                                    >
                                        معطل
                                    </option>

                                </select>

                                @error('active')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>


                        {{-- كلمة المرور --}}
                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label for="password">
                                    كلمة المرور
                                </label>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                >

                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>


                        {{-- تأكيد كلمة المرور --}}
                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label for="password_confirmation">
                                    تأكيد كلمة المرور
                                </label>

                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    class="form-control"
                                >

                            </div>

                        </div>

                    </div>


                    {{-- ========================================= --}}
                    {{-- الصورة --}}
                    {{-- ========================================= --}}

                    <h5 class="mb-3 mt-4">
                        الصورة الشخصية
                    </h5>


                    <div class="form-group mb-4">

                        <label for="photo">
                            الصورة
                        </label>

                        <input
                            type="file"
                            id="photo"
                            name="photo"
                            class="form-control @error('photo') is-invalid @enderror"
                            accept="image/*"
                        >

                        @error('photo')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- ========================================= --}}
                    {{-- زر الحفظ --}}
                    {{-- ========================================= --}}

                    <div class="text-center">

                        <button
                            type="submit"
                            class="btn btn-primary px-4"
                        >
                            إضافة المستخدم
                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

@endsection
```

```blade
@extends('layouts.main_layout')

@section('title', 'تعديل موظف')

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
                            تعديل موظف
                        </li>

                    </ol>
                </div>

            </div>

        </div>
    </div>
@endsection


@section('content')

    <div class="container-fluid mb-5">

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


        <div class="card shadow-sm w-75 mx-auto mb-5">

            {{-- عنوان الصفحة --}}
            <div class="card-header bg-primary text-white">

                <h4 class="mb-0">
                    تعديل بيانات المستخدم
                </h4>

            </div>


            <div class="card-body">

                <form
                    action="{{ route('users.update', $user->id) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    @csrf
                    @method('PUT')


                    {{-- ========================================= --}}
                    {{-- بيانات الموظف --}}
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
                                    value="{{ old('fname', $user->fname) }}"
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
                                    value="{{ old('sname', $user->sname) }}"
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
                                    value="{{ old('lname', $user->lname) }}"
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
                                    value="{{ old('tname', $user->tname) }}"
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
                                    value="{{ old('username', $user->username) }}"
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
                                    value="{{ old('email', $user->email) }}"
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
                                    value="{{ old('phone', $user->phone) }}"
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
                                        {{ old('active', $user->active) == 1 ? 'selected' : '' }}
                                    >
                                        مفعل
                                    </option>

                                    <option
                                        value="0"
                                        {{ old('active', $user->active) == 0 ? 'selected' : '' }}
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

                    </div>


                    {{-- ========================================= --}}
                    {{-- كلمة المرور --}}
                    {{-- ========================================= --}}

                    <h5 class="mb-3 mt-4">
                        تغيير كلمة المرور
                    </h5>

                    <div class="row">

                        {{-- كلمة المرور الجديدة --}}
                        <div class="col-md-6">

                            <div class="form-group mb-3">

                                <label for="password">
                                    كلمة المرور الجديدة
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


                    {{-- الصورة الحالية --}}
                    <div class="form-group mb-3">

                        <label>
                            الصورة الحالية
                        </label>

                        <div class="mt-2">

                            @if ($user->photo)

                                <img
                                    src="{{ asset('storage/' . $user->photo) }}"
                                    width="120"
                                    class="img-thumbnail"
                                    alt="الصورة الشخصية"
                                >

                            @else

                                <p class="text-muted mb-0">
                                    لا توجد صورة
                                </p>

                            @endif

                        </div>

                    </div>


                    {{-- تغيير الصورة --}}
                    <div class="form-group mb-4">

                        <label for="photo">
                            تغيير الصورة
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
                    {{-- زر التحديث --}}
                    {{-- ========================================= --}}

                    <div class="text-center">

                        <button
                            type="submit"
                            class="btn btn-primary px-5"
                        >
                            تحديث البيانات
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
```

@extends('layouts.main_layout')

@section('title', 'تخصيص الأدوار للمستخدمين')

@section('breadcrumb')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">تخصيص الأدوار للمستخدمين</h1>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="col-md-12">

    {{-- رسالة النجاح --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- رسائل الأخطاء --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form action="{{ route('assign_role_to_users') }}" method="POST">
        @csrf

        <div class="card p-3 shadow-sm">

            {{-- اختيار Role --}}
            <div class="form-group mb-3">
                <label>الدور</label>
                <select name="role_id"
                        class="form-control @error('role_id') is-invalid @enderror">

                    <option value="">-- اختر الدور --</option>

                    @foreach($roles as $role)
                        <option value="{{ $role->id }}"
                            {{ old('role_id') == $role->id ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach

                </select>

                @error('role_id')
                    <div class="text-danger mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>


            {{-- اختيار Users --}}
            <div class="form-group mb-3">
                <label>المستخدمين</label>

                <select name="users[]"
                        multiple
                        class="form-control @error('users') is-invalid @enderror">

                    @foreach($users as $user)
                        <option value="{{ $user->id }}"
                            {{ in_array($user->id, old('users', [])) ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach

                </select>

                @error('users')
                    <div class="text-danger mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>


            {{-- زر الإرسال --}}
            <div class="text-center">
                <button type="submit" class="btn btn-primary px-4">
                    منح الدور
                </button>
            </div>

        </div>
    </form>

</div>
@endsection
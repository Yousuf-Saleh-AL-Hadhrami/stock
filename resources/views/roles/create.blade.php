@extends('layouts.main_layout')

@section('title', 'إضافة دور')

@section('breadcrumb')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">إضافة دور جديد</h1>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="col-md-12">

        {{-- عرض جميع الأخطاء --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('roles.store') }}"
            method="POST"
            style="width: 80%; margin: 0 auto; background-color: white;"
        >
            @csrf

            <div class="card shadow-sm">
                <div class="card-body">

                    {{-- اسم الدور --}}
                    <div class="form-group mb-3">
                        <label for="name">اسم الدور</label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}"
                        >

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- الصلاحيات --}}
                    <div class="form-group mb-3">

                        <label class="d-block mb-2">
                            الصلاحيات
                        </label>

                        @foreach (config('permissions') as $groupKey => $group)

                            {{-- صلاحية مفردة --}}
                            @if (!is_array($group)

                                )
                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="permissions[]"
                                        value="{{ $groupKey }}"
                                        {{ in_array($groupKey, old('permissions', [])) ? 'checked' : '' }}
                                    >

                                    <label class="form-check-label">
                                        {{ $group }}
                                    </label>
                                </div>

                            @else

                                {{-- عنوان المجموعة --}}
                                <div class="mt-3 mb-2 fw-bold text-primary">
                                    {{ __('permissions.groups.' . $groupKey) }}
                                </div>

                                {{-- عناصر المجموعة --}}
                                @foreach ($group as $permission => $label)
                                    <div class="form-check ms-3">

                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="permissions[]"
                                            value="{{ $permission }}"
                                            {{ in_array($permission, old('permissions', [])) ? 'checked' : '' }}
                                        >

                                        <label class="form-check-label">
                                            {{ $label }}
                                        </label>

                                    </div>
                                @endforeach

                            @endif

                        @endforeach

                        @error('permissions')
                            <div class="text-danger mt-2">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- زر الحفظ --}}
                    <div class="text-center">
                        <button
                            type="submit"
                            class="btn btn-success px-4"
                        >
                            إضافة الدور
                        </button>
                    </div>

                </div>
            </div>
        </form>

    </div>
@endsection
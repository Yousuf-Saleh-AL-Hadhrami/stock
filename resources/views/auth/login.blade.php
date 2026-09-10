<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>تسجيل الدخول</title>

  <link rel="stylesheet" href="{{ asset('admin/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('admin/css/bootstrap_rtl-v4.2.1/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('admin/css/bootstrap_rtl-v4.2.1/custom_rtl.css') }}">
  <link rel="stylesheet" href="{{ asset('admin/dist/css/adminlte.min.css') }}">
  <link rel="stylesheet" href="{{ asset('admin/fonts/SansPro/SansPro.min.css') }}">
  <link rel="stylesheet" href="{{ asset('admin/css/mycustomstyle.css') }}">

  <style>
    body {
      text-align: right;
      direction: rtl;
      background-color: #f4f6f9;
      font-family: 'Cairo', sans-serif;
    }

    .login-box {
      margin: 5% auto;
      width: 360px;
    }

    .login-card-body {
      border-radius: 10px;
      box-shadow: 0 0 10px #ccc;
    }

    /* ===== RTL FIX ===== */

    .form-control {
      text-align: right;
      direction: rtl;
    }

    .input-group {
      direction: ltr; /* مهم لعمل ترتيب صحيح */
    }

    .input-group .form-control {
      border-radius: 0 .25rem .25rem 0;
    }

    .input-group-text {
      border-radius: .25rem 0 0 .25rem;
      border-left: 0;
      border-right: 1px solid #ced4da;
      background-color: #f8f9fa;
    }

    .text-danger {
      font-size: 13px;
    }
  </style>
</head>

<body>

<div class="login-box">
  <div class="card">
    <div class="card-body login-card-body">

      {{-- العنوان --}}
      <p class="login-box-msg">
        تسجيل الدخول إلى النظام
      </p>

      {{-- خطأ تسجيل الدخول العام --}}
      @if ($errors->has('login_error'))
        <div class="alert alert-danger text-center">
          {{ $errors->first('login_error') }}
        </div>
      @endif

      <form action="{{ route('login') }}" method="post">
        @csrf

        {{-- USERNAME --}}
        <div class="input-group mb-2">

          <input type="text"
                 name="username"
                 class="form-control"
                 placeholder="اسم المستخدم"
                 value="{{ old('username') }}">

          <div class="input-group-append">
            <span class="input-group-text">
              <i class="fas fa-user"></i>
            </span>
          </div>

        </div>

        @error('username')
          <div class="text-danger mb-3">
            {{ $message }}
          </div>
        @enderror

        {{-- PASSWORD --}}
        <div class="input-group mb-2">

          <input type="password"
                 name="password"
                 class="form-control"
                 placeholder="كلمة المرور">

          <div class="input-group-append">
            <span class="input-group-text">
              <i class="fas fa-lock"></i>
            </span>
          </div>

        </div>

        @error('password')
          <div class="text-danger mb-3">
            {{ $message }}
          </div>
        @enderror

        {{-- REMEMBER + BUTTON --}}
        <div class="row">

          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" name="remember" id="remember">
              <label for="remember">تذكرني</label>
            </div>
          </div>

          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block btn-flat">
              دخول
            </button>
          </div>

        </div>

      </form>

      <p class="mt-3 mb-1">
        <a href="#">نسيت كلمة المرور؟</a>
      </p>

      <p class="mb-0">
        <a href="register.html" class="text-center">
          تسجيل عضوية جديدة
        </a>
      </p>

    </div>
  </div>
</div>

</body>
</html>
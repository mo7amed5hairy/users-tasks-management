<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>تسجيل جديد — {{ config('app.name') }}</title>
<script src="{{ asset('js/tailwind.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="flex items-center justify-center p-6" style="min-height:100vh">
  <div class="card w-full max-w-md p-8">
    <div class="flex flex-col items-center text-center mb-6">
      <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-sky-500 to-indigo-600 flex items-center justify-center text-white shadow-lg p-3">
        <img src="{{ asset('images/logo.svg') }}" alt="logo" class="w-full h-full">
      </div>
      <h1 class="text-2xl font-extrabold mt-4 text-slate-900">{{ config('app.name') }}</h1>
      <p class="text-slate-500 text-sm mt-1">إنشاء حساب جديد</p>
    </div>

    <form id="registerForm" data-ajax="true" action="{{ route('register') }}" method="POST" class="space-y-4">
      @csrf
      <div>
        <label class="label">الاسم</label>
        <input class="input" name="name" placeholder="الاسم الكامل" required>
      </div>
      <div>
        <label class="label">البريد الإلكتروني</label>
        <input class="input" type="email" name="email" placeholder="example@mail.com" required>
      </div>
      <div>
        <label class="label">رقم الهاتف</label>
        <input class="input" name="phone" placeholder="05xxxxxxxx" dir="ltr">
      </div>
      <div>
        <label class="label">كلمة المرور</label>
        <input class="input" type="password" name="password" placeholder="أقل شيء 8 أحرف" required>
      </div>
      <div>
        <label class="label">تأكيد كلمة المرور</label>
        <input class="input" type="password" name="password_confirmation" placeholder="تأكيد كلمة المرور" required>
      </div>
      <button type="submit" class="btn btn-success w-full justify-center">تسجيل</button>
    </form>

    <div class="mt-4 text-center text-sm text-slate-500">
      لديك حساب بالفعل؟ <a href="{{ route('login') }}" class="text-sky-600 font-bold hover:underline">تسجيل دخول</a>
    </div>

    @if($errors->any())
    <div class="mt-4 p-3 bg-red-50 border border-red-100 rounded-xl text-xs text-red-800 leading-6">
      @foreach($errors->all() as $error)
        <div>⚠️ {{ $error }}</div>
      @endforeach
    </div>
    @endif
  </div>

  <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>

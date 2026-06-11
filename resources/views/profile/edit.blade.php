@extends('layouts.admin')

@section('title', 'تعديل البروفايل')
@section('page_title', 'تعديل البروفايل')
@section('page_subtitle', 'تحديث بياناتك الشخصية')

@section('content')
<div class="max-w-2xl mx-auto">
  <div class="card p-6">
    <form id="profileForm" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="flex flex-col items-center mb-6">
        @if($user->image)
          <img id="profilePreview" class="img-preview" src="{{ $user->image_url }}" style="width:96px;height:96px;border-radius:50%;object-fit:cover">
        @else
          <div class="avatar avatar-lg bg-gradient-to-br from-sky-500 to-indigo-600 text-white mb-3" id="profileAvatar">
            {{ substr($user->name, 0, 2) }}
          </div>
          <img id="profilePreview" class="img-preview hidden">
        @endif

        <div class="upload-area mt-2">
          <label class="btn btn-ghost text-sm cursor-pointer">
            📷 تغيير الصورة
            <input type="file" name="image" id="imageInput" accept="image/*" class="hidden">
          </label>
          <div class="progress-bar-wrap" id="uploadProgress" style="display:none">
            <div class="progress-bar-fill" id="progressFill"></div>
            <span class="progress-text" id="progressText">0%</span>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="label">الاسم</label>
          <input class="input" name="name" value="{{ $user->name }}" required>
        </div>
        <div>
          <label class="label">البريد الإلكتروني</label>
          <input class="input" type="email" name="email" value="{{ $user->email }}" required>
        </div>
        <div>
          <label class="label">رقم الهاتف</label>
          <input class="input" name="phone" value="{{ $user->phone }}" dir="ltr">
        </div>
        <div>
          <label class="label">كلمة المرور (اتركها فارغة إن لم ترد التغيير)</label>
          <input class="input" type="password" name="password">
        </div>
        <div>
          <label class="label">تأكيد كلمة المرور</label>
          <input class="input" type="password" name="password_confirmation">
        </div>
        <div class="md:col-span-2">
          <label class="label">العنوان</label>
          <textarea class="input" name="address" rows="2">{{ $user->address }}</textarea>
        </div>
      </div>

      <hr class="my-5 border-slate-100">

      <h3 class="font-extrabold text-slate-800 mb-3">🌐 روابط التواصل الاجتماعي (اختياري)</h3>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="label">فيسبوك</label>
          <input class="input" name="social_links[facebook]" dir="ltr" value="{{ $user->social_links['facebook'] ?? '' }}" placeholder="https://facebook.com/...">
        </div>
        <div>
          <label class="label">تويتر</label>
          <input class="input" name="social_links[twitter]" dir="ltr" value="{{ $user->social_links['twitter'] ?? '' }}" placeholder="https://twitter.com/...">
        </div>
        <div>
          <label class="label">انستغرام</label>
          <input class="input" name="social_links[instagram]" dir="ltr" value="{{ $user->social_links['instagram'] ?? '' }}" placeholder="https://instagram.com/...">
        </div>
        <div>
          <label class="label">لينكد إن</label>
          <input class="input" name="social_links[linkedin]" dir="ltr" value="{{ $user->social_links['linkedin'] ?? '' }}" placeholder="https://linkedin.com/...">
        </div>
      </div>

      <div class="flex gap-2 mt-5 justify-end">
        <a href="{{ route('profile.show') }}" class="btn btn-ghost">إلغاء</a>
        <button type="submit" class="btn btn-primary">💾 حفظ التغييرات</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const fileInput = document.getElementById('imageInput');
  const preview = document.getElementById('profilePreview');
  const avatar = document.getElementById('profileAvatar');

  fileInput?.addEventListener('change', function() {
    if (this.files?.[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        preview.src = e.target.result;
        preview.classList.remove('hidden');
        preview.style.cssText = 'width:96px;height:96px;border-radius:50%;object-fit:cover';
        if (avatar) avatar.classList.add('hidden');
      };
      reader.readAsDataURL(this.files[0]);
    }
  });

  // Upload with progress bar
  const form = document.getElementById('profileForm');
  if (form) {
    form.addEventListener('submit', async function(e) {
      const hasFile = fileInput?.files?.length > 0;
      if (!hasFile) return;

      e.preventDefault();

      const progressWrap = document.getElementById('uploadProgress');
      const progressFill = document.getElementById('progressFill');
      const progressText = document.getElementById('progressText');
      const submitBtn = form.querySelector('[type="submit"]');
      const formData = new FormData(form);

      progressWrap.style.display = 'block';
      submitBtn.disabled = true;
      submitBtn.innerHTML = '⏳ جاري الرفع...';

      const xhr = new XMLHttpRequest();

      xhr.upload.onprogress = function(e) {
        if (e.lengthComputable) {
          const pct = Math.round((e.loaded / e.total) * 100);
          progressFill.style.width = pct + '%';
          progressText.textContent = pct + '%';
        }
      };

      xhr.onload = function() {
        progressFill.style.width = '100%';
        progressText.textContent = '✅ تم';

        setTimeout(() => {
          progressWrap.style.display = 'none';
          progressFill.style.width = '0%';
        }, 1500);

        submitBtn.disabled = false;
        submitBtn.innerHTML = '💾 حفظ التغييرات';

        if (xhr.status >= 200 && xhr.status < 300) {
          const data = JSON.parse(xhr.responseText);
          App.toast(data.message || 'تم الحفظ بنجاح', 'success');
          if (data.redirect) setTimeout(() => window.location.href = data.redirect, 500);
        } else {
          let msg = 'حدث خطأ';
          try {
            const data = JSON.parse(xhr.responseText);
            msg = data.message || msg;
            if (data.errors) msg = Object.values(data.errors).flat().join('\n');
          } catch(_) {}
          App.toast(msg, 'error');
        }
      };

      xhr.onerror = function() {
        App.toast('فشل الاتصال بالخادم', 'error');
        submitBtn.disabled = false;
        submitBtn.innerHTML = '💾 حفظ التغييرات';
      };

      xhr.open('POST', form.action);
      xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
      xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]')?.content);
      xhr.send(formData);
    });
  }
});
</script>
@endpush

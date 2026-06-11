@extends('layouts.admin')

@section('title', 'البروفايل')
@section('page_title', 'البروفايل الشخصي')
@section('page_subtitle', 'معلومات حسابك')

@section('content')
<div class="max-w-3xl mx-auto">
  {{-- Profile Card --}}
  <div class="card p-6 mb-6">
    <div class="flex items-center gap-5">
      @if($user->image)
        <img src="{{ $user->image_url }}" class="avatar avatar-lg" style="object-fit:cover">
      @else
        <div class="avatar avatar-lg bg-gradient-to-br from-sky-500 to-indigo-600 text-white">
          {{ substr($user->name, 0, 2) }}
        </div>
      @endif
      <div class="flex-1">
        <h2 class="text-2xl font-extrabold text-slate-900">{{ $user->name }}</h2>
        <p class="text-slate-500">{{ $user->email }}</p>
        <div class="flex gap-2 mt-2">
          @if($user->isAdmin())
            <span class="pill pill-violet">مدير</span>
          @else
            <span class="pill pill-blue">مستخدم</span>
          @endif
          <span class="pill pill-amber">{{ number_format($user->points) }} نقطة</span>
        </div>
      </div>
      <a href="{{ route('profile.edit') }}" class="btn btn-primary">✏️ تعديل</a>
    </div>

    <hr class="my-5 border-slate-100">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <span class="text-xs text-slate-400 block">رقم الهاتف</span>
        <span class="font-semibold">{{ $user->phone ?? 'غير محدد' }}</span>
      </div>
      <div>
        <span class="text-xs text-slate-400 block">العنوان</span>
        <span class="font-semibold">{{ $user->address ?? 'غير محدد' }}</span>
      </div>
      <div>
        <span class="text-xs text-slate-400 block">تاريخ التسجيل</span>
        <span class="font-semibold">{{ $user->created_at->format('Y/m/d') }}</span>
      </div>
      <div>
        <span class="text-xs text-slate-400 block">الحالة</span>
        @if($user->status === 'active')
          <span class="pill pill-green">نشط</span>
        @else
          <span class="pill pill-rose">غير نشط</span>
        @endif
      </div>
    </div>

    @if($user->social_links)
    <hr class="my-5 border-slate-100">
    <div>
      <span class="text-xs text-slate-400 block mb-2">روابط التواصل</span>
      <div class="flex flex-wrap gap-2">
        @foreach($user->social_links as $platform => $link)
          @if($link)
          <a href="{{ $link }}" target="_blank" rel="noopener" class="btn btn-ghost text-sm">
            {{ $platform == 'facebook' ? 'فيسبوك' : ($platform == 'twitter' ? 'تويتر' : ($platform == 'instagram' ? 'انستغرام' : ($platform == 'linkedin' ? 'لينكد إن' : $platform))) }}
          </a>
          @endif
        @endforeach
      </div>
    </div>
    @endif
  </div>

  {{-- Points History --}}
  <div class="card p-5">
    <h2 class="text-lg font-extrabold text-slate-900 mb-4">📋 سجل النقاط</h2>
    <div class="table-wrap">
      <table class="data" id="profileTransactionsTable">
        <thead>
          <tr>
            <th>#</th>
            <th>النقاط</th>
            <th>النوع</th>
            <th>السبب</th>
            <th>المهمة</th>
            <th>بواسطة</th>
            <th>التاريخ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($transactions as $index => $t)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td class="font-bold">{{ $t->points }}</td>
            <td>
              @if($t->type === 'add')
                <span class="pill pill-green">إضافة</span>
              @else
                <span class="pill pill-rose">خصم</span>
              @endif
            </td>
            <td>{{ $t->reason ?? '—' }}</td>
            <td>
              @if($t->task)
                <span class="pill pill-amber text-xs">{{ $t->task->title }}</span>
              @else
                <span class="text-slate-400">—</span>
              @endif
            </td>
            <td>{{ $t->creator->name }}</td>
            <td class="text-xs text-slate-500">{{ $t->created_at->format('Y/m/d h:i A') }}</td>
          </tr>
          @empty
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(function() {
  $('#profileTransactionsTable').DataTable({
    language: { url: '{{ asset('js/ar.json') }}' },
    columnDefs: [{ targets: [3, 4, 5], orderable: false }],
    order: [[6, 'desc']]
  });
});
</script>
@endpush

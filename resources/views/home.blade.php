@extends('layouts.admin')

@section('title', 'الرئيسية')
@section('page_title', 'الصفحة الرئيسية')
@section('page_subtitle')
  مرحباً بعودتك، {{ $user->name }}
@stop

@section('content')

{{-- Stats Cards --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
  <div class="stat" style="background:linear-gradient(135deg,#0ea5e9,#0284c7)">
    <div class="l">نقاطي</div>
    <div class="v">{{ number_format($user->points) }}</div>
  </div>
  <div class="stat" style="background:linear-gradient(135deg,#10b981,#059669)">
    <div class="l">حالة الحساب</div>
    <div class="v">{{ $user->status === 'active' ? 'نشط' : 'غير نشط' }}</div>
  </div>
  <div class="stat" style="background:linear-gradient(135deg,#f59e0b,#d97706)">
    <div class="l">آخر معاملة</div>
    <div class="v">{{ $transactions->first()?->created_at?->diffForHumans() ?? '—' }}</div>
  </div>
</div>

{{-- Task Stats --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
  <div class="stat" style="background:linear-gradient(135deg,#6366f1,#4f46e5)">
    <div class="l">إجمالي المهام</div>
    <div class="v">{{ $taskStats['total'] }}</div>
  </div>
  <div class="stat" style="background:linear-gradient(135deg,#10b981,#059669)">
    <div class="l">المهام المنجزة</div>
    <div class="v">{{ $taskStats['completed'] }}</div>
  </div>
  <div class="stat" style="background:linear-gradient(135deg,#f59e0b,#d97706)">
    <div class="l">المهام المتبقية</div>
    <div class="v">{{ $taskStats['pending'] }}</div>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

  {{-- Profile Info --}}
  <div class="card p-5">
    <div class="flex items-center gap-4 mb-4">
      @if($user->image)
        <img src="{{ $user->image_url }}" class="avatar avatar-lg" style="object-fit:cover">
      @else
        <div class="avatar avatar-lg bg-gradient-to-br from-sky-500 to-indigo-600 text-white">
          {{ substr($user->name, 0, 2) }}
        </div>
      @endif
      <div>
        <h2 class="text-xl font-extrabold text-slate-900">{{ $user->name }}</h2>
        <p class="text-sm text-slate-500">{{ $user->email }}</p>
      </div>
    </div>
    <div class="space-y-2 text-sm">
      <div><span class="text-slate-400">الهاتف:</span> <span class="font-semibold">{{ $user->phone ?? 'غير محدد' }}</span></div>
      @if($user->address)
      <div><span class="text-slate-400">العنوان:</span> <span class="font-semibold">{{ $user->address }}</span></div>
      @endif
      <div><span class="text-slate-400">تاريخ التسجيل:</span> <span class="font-semibold">{{ $user->created_at->format('Y/m/d') }}</span></div>
    </div>
  </div>

  {{-- Recent Transactions --}}
  <div class="card p-5">
    <h2 class="text-lg font-extrabold text-slate-900 mb-4">📋 آخر معاملات النقاط</h2>
    <div class="table-wrap">
      <table class="data" id="homeTransactionsTable">
        <thead>
          <tr>
            <th>#</th>
            <th>النقاط</th>
            <th>النوع</th>
            <th>السبب</th>
            <th>المهمة</th>
            <th>التاريخ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($transactions as $i => $t)
          <tr>
            <td>{{ $i + 1 }}</td>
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
            <td class="text-xs text-slate-500">{{ $t->created_at->format('Y/m/d') }}</td>
          </tr>
          @empty
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- Quick Actions --}}
<div class="mt-6">
  <h2 class="text-lg font-extrabold text-slate-900 mb-3">إجراءات سريعة</h2>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <a href="{{ route('tasks.index') }}" class="card p-5 hover:shadow-lg transition block">
      <div class="flex items-center justify-between mb-2">
        <span class="text-3xl">📋</span>
        <span class="pill pill-violet">عرض</span>
      </div>
      <div class="text-lg font-extrabold text-slate-900">مهامي</div>
      <div class="text-sm text-slate-500 mt-1">عرض المهام المسندة إليك</div>
    </a>
    <a href="{{ route('profile.show') }}" class="card p-5 hover:shadow-lg transition block">
      <div class="flex items-center justify-between mb-2">
        <span class="text-3xl">👤</span>
        <span class="pill pill-blue">عرض</span>
      </div>
      <div class="text-lg font-extrabold text-slate-900">البروفايل الشخصي</div>
      <div class="text-sm text-slate-500 mt-1">عرض وتعديل بياناتك</div>
    </a>
    <a href="{{ route('profile.edit') }}" class="card p-5 hover:shadow-lg transition block">
      <div class="flex items-center justify-between mb-2">
        <span class="text-3xl">✏️</span>
        <span class="pill pill-amber">تعديل</span>
      </div>
      <div class="text-lg font-extrabold text-slate-900">تعديل البيانات</div>
      <div class="text-sm text-slate-500 mt-1">تحديث الصورة والعنوان وروابط التواصل</div>
    </a>
  </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
  $('#homeTransactionsTable').DataTable({
    language: { url: '{{ asset('js/ar.json') }}' },
    order: [[5, 'desc']],
    columnDefs: [{ orderable: false, targets: [3, 4] }]
  });
});
</script>
@endpush

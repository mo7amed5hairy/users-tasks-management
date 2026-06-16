@extends('layouts.admin')

@section('title', 'الرئيسية')
@section('page_title', 'لوحة التحكم')
@section('page_subtitle', 'نظرة عامة على النظام')

@section('content')

{{-- Stats Cards --}}
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
  <div class="stat" style="background:linear-gradient(135deg,#0ea5e9,#0284c7)">
    <div class="l">إجمالي المستخدمين</div>
    <div class="v">{{ $stats['total_users'] }}</div>
  </div>
  <div class="stat" style="background:linear-gradient(135deg,#10b981,#059669)">
    <div class="l">المستخدمين النشطين</div>
    <div class="v">{{ $stats['active_users'] }}</div>
  </div>
  <div class="stat" style="background:linear-gradient(135deg,#f59e0b,#d97706)">
    <div class="l">إجمالي النقاط</div>
    <div class="v">{{ number_format($stats['total_points']) }}</div>
  </div>
  <div class="stat" style="background:linear-gradient(135deg,#ec4899,#be185d)">
    <div class="l">المعاملات</div>
    <div class="v">{{ $stats['recent_transactions'] }}</div>
  </div>
</div>

{{-- Task Stats --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
  <div class="stat" style="background:linear-gradient(135deg,#6366f1,#4f46e5)">
    <div class="l">إجمالي المهام</div>
    <div class="v">{{ $stats['total_tasks'] }}</div>
  </div>
  <div class="stat" style="background:linear-gradient(135deg,#10b981,#059669)">
    <div class="l">المهام المنجزة</div>
    <div class="v">{{ $stats['completed_tasks'] }}</div>
  </div>
  <div class="stat" style="background:linear-gradient(135deg,#f59e0b,#d97706)">
    <div class="l">المهام قيد التنفيذ</div>
    <div class="v">{{ $stats['pending_tasks'] }}</div>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

  {{-- Top Users by Points --}}
  <div class="card p-5">
    <h2 class="text-lg font-extrabold text-slate-900 mb-4">🏆 أكثر المستخدمين نقاطاً</h2>
    @if($top_users->count() > 0)
    <table class="data w-full" id="topUsersTable">
      <thead>
        <tr>
          <th>#</th>
          <th>المستخدم</th>
          <th>النقاط</th>
        </tr>
      </thead>
      <tbody>
        @foreach($top_users as $index => $user)
        <tr>
          <td>{{ $index + 1 }}</td>
          <td class="flex items-center gap-2">
            @if($user->image)
              <img src="{{ $user->image_url }}" class="avatar avatar-sm" style="object-fit:cover">
            @else
              <div class="avatar avatar-sm bg-gradient-to-br from-sky-500 to-indigo-600 text-white text-xs">
                {{ substr($user->name, 0, 2) }}
              </div>
            @endif
            <span class="font-semibold">{{ $user->name }}</span>
          </td>
          <td><span class="pill pill-amber">{{ number_format($user->points) }} نقطة</span></td>
        </tr>
        @endforeach
      </tbody>
    </table>
    @else
    <div class="text-center text-slate-400 py-6">لا يوجد مستخدمين بعد</div>
    @endif
  </div>

  {{-- Recent Transactions --}}
  <div class="card p-5">
    <h2 class="text-lg font-extrabold text-slate-900 mb-4">📋 آخر المعاملات</h2>
    @if($recent_transactions->count() > 0)
    <div class="table-wrap">
      <table class="data" id="recentTransactionsTable">
        <thead>
          <tr>
            <th>المستخدم</th>
            <th>النقاط</th>
            <th>النوع</th>
            <th>التاريخ</th>
          </tr>
        </thead>
        <tbody>
          @foreach($recent_transactions as $t)
          <tr>
            <td class="font-semibold">{{ $t->user->name }}</td>
            <td>{{ $t->points }}</td>
            <td>
              @if($t->type === 'add')
                <span class="pill pill-green">إضافة</span>
              @else
                <span class="pill pill-rose">خصم</span>
              @endif
            </td>
            <td class="text-slate-500 text-xs">{{ $t->created_at->diffForHumans() }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @else
    <div class="text-center text-slate-400 py-6">لا توجد معاملات بعد</div>
    @endif
  </div>
</div>

{{-- Quick Actions --}}
<div class="mt-6">
  <h2 class="text-lg font-extrabold text-slate-900 mb-3">إجراءات سريعة</h2>
  <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
    <a href="{{ route('admin.users.index') }}" class="card p-5 hover:shadow-lg transition block">
      <div class="flex items-center justify-between mb-3">
        <span class="text-3xl">👥</span>
        <span class="pill pill-blue">إدارة</span>
      </div>
      <div class="text-lg font-extrabold text-slate-900">إدارة المستخدمين</div>
      <div class="text-sm text-slate-500 mt-1">إضافة / تعديل / حذف المستخدمين</div>
    </a>
    <a href="{{ route('admin.points.index') }}" class="card p-5 hover:shadow-lg transition block">
      <div class="flex items-center justify-between mb-3">
        <span class="text-3xl">⭐</span>
        <span class="pill pill-amber">نقاط</span>
      </div>
      <div class="text-lg font-extrabold text-slate-900">نظام النقاط</div>
      <div class="text-sm text-slate-500 mt-1">إضافة / خصم نقاط وعرض السجل</div>
    </a>
    <a href="{{ route('admin.tasks.index') }}" class="card p-5 hover:shadow-lg transition block">
      <div class="flex items-center justify-between mb-3">
        <span class="text-3xl">📋</span>
        <span class="pill pill-violet">مهام</span>
      </div>
      <div class="text-lg font-extrabold text-slate-900">إدارة المهام</div>
      <div class="text-sm text-slate-500 mt-1">تكليف المستخدمين بمهام ومتابعتها</div>
    </a>
    <a href="{{ route('profile.show') }}" class="card p-5 hover:shadow-lg transition block">
      <div class="flex items-center justify-between mb-3">
        <span class="text-3xl">👤</span>
        <span class="pill pill-violet">بروفايل</span>
      </div>
      <div class="text-lg font-extrabold text-slate-900">البروفايل الشخصي</div>
      <div class="text-sm text-slate-500 mt-1">عرض وتعديل بياناتك الشخصية</div>
    </a>
  </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
  $('#topUsersTable').DataTable({
    language: { url: '{{ asset('js/ar.json') }}' },
    paging: false,
    info: false,
    searching: false,
    order: [[2, 'desc']],
    columnDefs: [{ orderable: false, targets: [0] }]
  });
  $('#recentTransactionsTable').DataTable({
    language: { url: '{{ asset('js/ar.json') }}' },
    paging: false,
    info: false,
    searching: false,
    order: [[3, 'desc']],
    columnDefs: [{ orderable: false, targets: [2] }]
  });
});
</script>
@endpush

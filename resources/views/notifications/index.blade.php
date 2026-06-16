@extends('layouts.admin')

@section('title', 'الإشعارات')
@section('page_title', '🔔 الإشعارات')
@section('page_subtitle', 'جميع الإشعارات')

@section('content')

<div class="card p-0">
  <div class="table-wrap">
    <table class="data" id="notificationsTable">
      <thead>
        <tr>
          <th>النوع</th>
          <th>المحتوى</th>
          <th>التاريخ</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse($notifications as $notification)
        <tr class="{{ $notification->read_at ? 'opacity-60' : '' }}">
          <td>
            @if($notification->type === 'task_assigned') 📋
            @elseif($notification->type === 'task_submitted') 📤
            @elseif($notification->type === 'task_accepted') ✅
            @elseif($notification->type === 'task_rejected') ❌
            @elseif($notification->type === 'points_added') ⭐
            @elseif($notification->type === 'points_deducted') ➖
            @else 🔔
            @endif
          </td>
          <td>
            <div class="font-semibold">
              @if($notification->type === 'task_assigned')
                تم تكليفك بمهمة: <a href="{{ route('tasks.show', $notification->data['task_id'] ?? 0) }}" class="notif-link text-sky-600 hover:underline" data-id="{{ $notification->id }}">{{ $notification->data['title'] ?? '' }}</a>
              @elseif($notification->type === 'task_submitted')
                قام <strong>{{ $notification->data['user_name'] ?? '' }}</strong> بتسليم مهمة: <a href="{{ route('tasks.show', $notification->data['task_id'] ?? 0) }}" class="notif-link text-sky-600 hover:underline" data-id="{{ $notification->id }}">{{ $notification->data['title'] ?? '' }}</a>
              @elseif($notification->type === 'task_accepted')
                ✅ تم قبول تسليم مهمتك: <a href="{{ route('tasks.show', $notification->data['task_id'] ?? 0) }}" class="notif-link text-emerald-600 hover:underline" data-id="{{ $notification->id }}">{{ $notification->data['title'] ?? '' }}</a>
              @elseif($notification->type === 'task_rejected')
                ❌ تم رفض تسليم مهمتك: <a href="{{ route('tasks.show', $notification->data['task_id'] ?? 0) }}" class="notif-link text-rose-600 hover:underline" data-id="{{ $notification->id }}">{{ $notification->data['title'] ?? '' }}</a>
                @if(!empty($notification->data['admin_notes']))
                  <div class="text-xs text-slate-500 mt-1">ملاحظات: {{ Str::limit($notification->data['admin_notes'], 100) }}</div>
                @endif
              @elseif($notification->type === 'points_added')
                ⭐ تم إضافة <strong>{{ $notification->data['points'] }}</strong> نقطة إلى رصيدك بواسطة {{ $notification->data['admin_name'] ?? 'المدير' }}
                @if(!empty($notification->data['reason']))
                  <div class="text-xs text-slate-500 mt-1">السبب: {{ $notification->data['reason'] }}</div>
                @endif
                @if(!empty($notification->data['task_title']))
                  <div class="text-xs text-slate-500 mt-1">عن المهمة: {{ $notification->data['task_title'] }}</div>
                @endif
              @elseif($notification->type === 'points_deducted')
                ➖ تم خصم <strong>{{ $notification->data['points'] }}</strong> نقطة من رصيدك بواسطة {{ $notification->data['admin_name'] ?? 'المدير' }}
                @if(!empty($notification->data['reason']))
                  <div class="text-xs text-slate-500 mt-1">السبب: {{ $notification->data['reason'] }}</div>
                @endif
              @else
                {{ $notification->data['message'] ?? 'إشعار' }}
              @endif
            </div>
          </td>
          <td class="text-xs">{{ $notification->created_at->diffForHumans() }}</td>
          <td>
            @if(!$notification->read_at)
            <button class="mark-read btn btn-ghost py-1 px-2 text-xs" data-id="{{ $notification->id }}">✓</button>
            @endif
          </td>
        </tr>
        @empty
        <tr><td></td><td></td><td></td><td></td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="mt-4 flex justify-end">
  @if($notifications->whereNull('read_at')->count() > 0)
  <button class="btn btn-ghost text-sm" id="markAllRead">✅ تحديد الكل كمقروء</button>
  @endif
</div>

@endsection

@push('scripts')
<script>
var notifBase = '{{ route('notifications.index') }}'.replace(/\/+$/, '');
var csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

// Mark notification read when clicking link, then navigate
document.addEventListener('click', async function(e) {
  var link = e.target.closest('.notif-link');
  if (!link) return;
  e.preventDefault();
  var id = link.dataset.id;
  if (id) {
    try {
      await fetch(notifBase + '/' + id + '/read', { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfToken } });
    } catch(e) {}
  }
  window.location.href = link.getAttribute('href');
});

$(document).ready(function() {
  $('#notificationsTable').DataTable({
    language: { url: '{{ asset('js/ar.json') }}' },
    order: [[2, 'desc']],
    columnDefs: [{ orderable: false, targets: [3] }]
  });
});

document.querySelectorAll('.mark-read').forEach(btn => {
  btn.addEventListener('click', async function() {
    const id = this.dataset.id;
    try {
      const res = await fetch(notifBase + '/' + id + '/read', { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfToken } });
      if (res.ok) {
        this.closest('tr').classList.add('opacity-60');
        this.remove();
      }
    } catch(e) {}
  });
});

document.getElementById('markAllRead')?.addEventListener('click', async function() {
  try {
    const res = await fetch(notifBase + '/read-all', { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfToken } });
    if (res.ok) {
      document.querySelectorAll('.mark-read').forEach(b => b.click());
      this.remove();
    }
  } catch(e) {}
});
</script>
@endpush

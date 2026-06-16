@extends('layouts.admin')

@section('title', $task->title)
@section('page_title', '📋 ' . $task->title)
@section('page_subtitle', 'تفاصيل المهمة')

@section('content')

@php
  $user = auth()->user();
  $isAssignedUser = $task->user_id === $user->id;
  $isAdmin = $user->isAdmin();
  $canSubmit = $isAssignedUser && in_array($task->status, ['assigned', 'incomplete']) && (!$task->isSubmitted() || $task->isResponded());
  $waitingReview = $task->isSubmitted() && !$task->isResponded();
  $isAccepted = $task->admin_response === 'accepted';
  $isRejected = $task->admin_response === 'rejected';
@endphp

<div class="max-w-3xl mx-auto">
  <div class="card p-6 mb-6">
    <div class="flex items-start justify-between mb-5">
      <div>
        <h2 class="text-2xl font-extrabold text-slate-900">{{ $task->title }}</h2>
        <div class="flex items-center gap-2 mt-2">
          @if($task->status === 'assigned')
            <span class="pill pill-amber">مسندة</span>
          @elseif($task->status === 'completed')
            <span class="pill pill-green">مكتملة</span>
          @else
            <span class="pill pill-rose">غير مكتملة</span>
          @endif
          @if($waitingReview)
            <span class="pill pill-violet">بانتظار المراجعة</span>
          @endif
          <span class="text-xs text-slate-400">{{ $task->created_at->format('Y/m/d h:i A') }}</span>
        </div>
      </div>
      <div class="flex gap-2">
        @if($canSubmit)
          <button class="btn btn-success" data-modal="submitTaskModal{{ $task->id }}">📤 تسليم المهمة</button>
        @endif
        <a href="{{ route('tasks.index') }}" class="btn btn-ghost text-sm">🔙 رجوع</a>
      </div>
    </div>

    <hr class="border-slate-100 mb-5">

    <div class="space-y-5">
      {{-- Assigned user --}}
      <div>
        <span class="text-xs text-slate-400 block mb-1">مسندة إلى</span>
        <div class="flex items-center gap-2">
          @if($task->user->image)
            <img src="{{ $task->user->image_url }}" class="avatar avatar-sm" style="object-fit:cover">
          @else
            <div class="avatar avatar-sm bg-gradient-to-br from-sky-500 to-indigo-600 text-white text-xs">
              {{ substr($task->user->name, 0, 2) }}
            </div>
          @endif
          <span class="font-semibold">{{ $task->user->name }}</span>
        </div>
      </div>

      {{-- Created by --}}
      <div>
        <span class="text-xs text-slate-400 block mb-1">بواسطة</span>
        <span class="font-semibold">{{ $task->creator->name }}</span>
      </div>

      {{-- Description --}}
      @if($task->description)
      <div>
        <span class="text-xs text-slate-400 block mb-1">الوصف</span>
        <div class="bg-slate-50 rounded-xl p-4 text-slate-700 leading-7 whitespace-pre-wrap">{{ $task->description }}</div>
      </div>
      @endif

      {{-- Task Attachments --}}
      @if($task->attachments->count() > 0)
      <div>
        <span class="text-xs text-slate-400 block mb-2">المرفقات ({{ $task->attachments->count() }})</span>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
          @foreach($task->attachments as $att)
            @php
              $ext = strtolower(pathinfo($att->original_name, PATHINFO_EXTENSION));
              $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']);
            @endphp
            <a href="{{ asset('uploads/' . $att->file_path) }}" target="_blank" class="block border border-slate-200 rounded-xl overflow-hidden hover:shadow-md transition">
              @if($isImage)
                <img src="{{ asset('uploads/' . $att->file_path) }}" class="w-full h-32 object-cover">
              @else
                <div class="h-32 flex items-center justify-center bg-slate-50 text-slate-400">
                  <div class="text-center">
                    <div class="text-3xl">📎</div>
                    <div class="text-xs mt-1 px-2 truncate max-w-[120px]">{{ $att->original_name }}</div>
                  </div>
                </div>
              @endif
            </a>
          @endforeach
        </div>
      </div>
      @endif
    </div>
  </div>

  {{-- Submission Section (User submitted) --}}
  @if($task->isSubmitted())
  <div class="card p-6 mb-6 border-r-4 border-r-amber-400">
    <div class="flex items-center gap-2 mb-4">
      <span class="text-xl">📤</span>
      <h3 class="text-lg font-extrabold text-slate-900">تسليم المهمة</h3>
      <span class="text-xs text-slate-400">{{ $task->submitted_at->diffForHumans() }}</span>
    </div>

    @if($task->submission_notes)
    <div class="mb-4">
      <span class="text-xs text-slate-400 block mb-1">ملاحظات التسليم</span>
      <div class="bg-amber-50 rounded-xl p-4 text-slate-700 leading-7 whitespace-pre-wrap">{{ $task->submission_notes }}</div>
    </div>
    @endif

    @if($task->submissionAttachments->count() > 0)
    <div>
      <span class="text-xs text-slate-400 block mb-2">مرفقات التسليم ({{ $task->submissionAttachments->count() }})</span>
      <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
        @foreach($task->submissionAttachments as $att)
          @php
            $ext = strtolower(pathinfo($att->original_name, PATHINFO_EXTENSION));
            $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']);
          @endphp
          <a href="{{ asset('uploads/' . $att->file_path) }}" target="_blank" class="block border border-slate-200 rounded-xl overflow-hidden hover:shadow-md transition">
            @if($isImage)
              <img src="{{ asset('uploads/' . $att->file_path) }}" class="w-full h-32 object-cover">
            @else
              <div class="h-32 flex items-center justify-center bg-slate-50 text-slate-400">
                <div class="text-center">
                  <div class="text-3xl">📎</div>
                  <div class="text-xs mt-1 px-2 truncate max-w-[120px]">{{ $att->original_name }}</div>
                </div>
              </div>
            @endif
          </a>
        @endforeach
      </div>
    </div>
    @endif

    {{-- Waiting for review --}}
    @if($waitingReview)
      <div class="mt-4 p-4 bg-slate-50 rounded-xl text-center">
        <div class="text-slate-500 font-semibold">⏳ في انتظار مراجعة {{ $task->creator->name }}</div>
      </div>
    @endif
  </div>
  @endif

  {{-- Admin Response Section --}}
  @if($task->isResponded())
  <div class="card p-6 mb-6 border-r-4 {{ $isAccepted ? 'border-r-emerald-400' : 'border-r-rose-400' }}">
    <div class="flex items-center gap-2 mb-4">
      <span class="text-xl">{{ $isAccepted ? '✅' : '❌' }}</span>
      <h3 class="text-lg font-extrabold text-slate-900">
        {{ $isAccepted ? 'تم قبول المهمة' : 'تم رفض المهمة' }}
      </h3>
      <span class="text-xs text-slate-400">{{ $task->admin_responded_at->diffForHumans() }}</span>
    </div>

    @if($task->admin_notes)
    <div class="mb-4">
      <span class="text-xs text-slate-400 block mb-1">ملاحظات المدير</span>
      <div class="bg-slate-50 rounded-xl p-4 text-slate-700 leading-7 whitespace-pre-wrap">{{ $task->admin_notes }}</div>
    </div>
    @endif

    @if($task->responseAttachments->count() > 0)
    <div>
      <span class="text-xs text-slate-400 block mb-2">مرفقات الرد ({{ $task->responseAttachments->count() }})</span>
      <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
        @foreach($task->responseAttachments as $att)
          @php
            $ext = strtolower(pathinfo($att->original_name, PATHINFO_EXTENSION));
            $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']);
          @endphp
          <a href="{{ asset('uploads/' . $att->file_path) }}" target="_blank" class="block border border-slate-200 rounded-xl overflow-hidden hover:shadow-md transition">
            @if($isImage)
              <img src="{{ asset('uploads/' . $att->file_path) }}" class="w-full h-32 object-cover">
            @else
              <div class="h-32 flex items-center justify-center bg-slate-50 text-slate-400">
                <div class="text-center">
                  <div class="text-3xl">📎</div>
                  <div class="text-xs mt-1 px-2 truncate max-w-[120px]">{{ $att->original_name }}</div>
                </div>
              </div>
            @endif
          </a>
        @endforeach
      </div>
    </div>
    @endif
  </div>
  @endif

  {{-- Admin Response Form (for admins only, when task is submitted and not yet responded) --}}
  @if($isAdmin && $waitingReview)
  <div class="card p-6 mb-6 border-r-4 border-r-sky-400">
    <div class="flex items-center gap-2 mb-4">
      <span class="text-xl">📝</span>
      <h3 class="text-lg font-extrabold text-slate-900">الرد على التسليم</h3>
    </div>

    <form data-ajax="true" action="{{ route('admin.tasks.respond', $task) }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="space-y-4">
        <div>
          <label class="label">قرار المراجعة</label>
          <select class="input" name="admin_response" required>
            <option value="">-- اختر القرار --</option>
            <option value="accepted">✅ قبول</option>
            <option value="rejected">❌ رفض</option>
          </select>
        </div>
        <div>
          <label class="label">ملاحظاتك</label>
          <textarea class="input" name="admin_notes" rows="4" placeholder="اكتب ملاحظاتك حول التسليم..."></textarea>
        </div>
        <div>
          <label class="label">إرفاق ملفات</label>
          <input class="input" type="file" name="attachments[]" multiple accept="image/*,.pdf,.doc,.docx,.zip">
        </div>
      </div>
      <div class="flex gap-2 mt-5 justify-end">
        <button type="submit" class="btn btn-primary">💾 إرسال الرد</button>
      </div>
    </form>
  </div>
  @endif
</div>

{{-- Submit Task Modal --}}
@if($canSubmit)
<div class="modal-overlay" id="submitTaskModal{{ $task->id }}">
  <div class="modal-content p-6">
    <div class="flex items-center justify-between mb-5">
      <h3 class="text-lg font-extrabold text-slate-900">📤 تسليم المهمة</h3>
      <button class="text-slate-400 hover:text-slate-600 text-xl" data-modal-close>&times;</button>
    </div>
    <form data-ajax="true" action="{{ route('tasks.submit', $task) }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="space-y-4">
        <div class="p-4 bg-amber-50 rounded-xl text-sm text-slate-700 leading-6">
          قم بوصف ما قمت بإنجازه في هذه المهمة، مع إرفاق أي ملفات تدعم تسليمك.
        </div>
        <div>
          <label class="label">ملاحظات الإنجاز</label>
          <textarea class="input" name="submission_notes" rows="5" placeholder="قم بوصف ما تم إنجازه في هذه المهمة..."></textarea>
        </div>
        <div>
          <label class="label">إرفاق ملفات</label>
          <input class="input" type="file" name="attachments[]" multiple accept="image/*,.pdf,.doc,.docx,.zip">
          <p class="text-xs text-slate-400 mt-1">صور, PDF, مستندات (اختياري)</p>
        </div>
      </div>
      <div class="flex gap-2 mt-5 justify-end">
        <button type="button" class="btn btn-ghost" data-modal-close>إلغاء</button>
        <button type="submit" class="btn btn-success">✅ إنهاء وتسليم</button>
      </div>
    </form>
  </div>
</div>
@endif

@endsection

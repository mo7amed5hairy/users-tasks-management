<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserTaskController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $tasks = $user->tasks()->with('creator', 'attachments')->latest()->get();
        $taskStats = [
            'total' => $user->tasks()->count(),
            'completed' => $user->tasks()->where('status', 'completed')->count(),
            'assigned' => $user->tasks()->where('status', 'assigned')->count(),
            'incomplete' => $user->tasks()->where('status', 'incomplete')->count(),
        ];
        return view('user.tasks.index', compact('tasks', 'taskStats'));
    }

    public function show(Task $task)
    {
        $user = auth()->user();
        if (!$user->isAdmin() && $task->user_id !== $user->id) {
            abort(403);
        }
        $task->load('user', 'creator', 'attachments', 'submissionAttachments', 'responseAttachments');
        return view('user.tasks.show', compact('task'));
    }

    public function submit(Request $request, Task $task): JsonResponse
    {
        $user = auth()->user();

        if ($task->user_id !== $user->id) {
            abort(403);
        }

        if (!in_array($task->status, ['assigned', 'incomplete'])) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن تسليم هذه المهمة في حالتها الحالية',
            ], 400);
        }

        $validated = $request->validate([
            'submission_notes' => 'nullable|string|max:5000',
            'attachments.*' => 'nullable|file|max:10240',
        ]);

        $updateData = [
            'submission_notes' => $validated['submission_notes'] ?? null,
            'submitted_at' => now(),
        ];

        if ($task->isResponded()) {
            $updateData['admin_notes'] = null;
            $updateData['admin_responded_at'] = null;
            $updateData['admin_response'] = null;
        }

        $task->update($updateData);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('task-attachments', 'public');
                $task->allAttachments()->create([
                    'type' => 'submission',
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }
        }

        $task->creator->notifications()->create([
            'type' => 'task_submitted',
            'data' => [
                'task_id' => $task->id,
                'title' => $task->title,
                'user_name' => $user->name,
            ],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تسليم المهمة بنجاح',
            'redirect' => route('tasks.show', $task),
        ]);
    }
}

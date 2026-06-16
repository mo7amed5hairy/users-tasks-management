<?php

namespace App\Http\Controllers;

use App\Models\PointsTransaction;
use App\Models\Task;
use App\Models\User;
use App\Http\Requests\PointsRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PointController extends Controller
{
    public function index(Request $request)
    {
        $query = PointsTransaction::with('user', 'creator', 'task')->latest();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->get();
        $users = User::where('status', 'active')->orderBy('name')->get();
        $tasks = Task::whereIn('status', ['completed', 'incomplete'])
            ->whereDoesntHave('pointsTransactions', function ($q) {
                $q->where('type', 'add');
            })
            ->with('user')
            ->latest()
            ->get();

        return view('admin.points.index', compact('transactions', 'users', 'tasks'));
    }

    public function store(PointsRequest $request): JsonResponse
    {
        $user = User::findOrFail($request->user_id);

        if ($request->filled('task_id')) {
            $task = Task::find($request->task_id);

            if (!$task || $task->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'المهمة المحددة غير مرتبطة بهذا المستخدم.',
                ], 400);
            }

            if ($task->status === 'incomplete') {
                return response()->json([
                    'success' => false,
                    'message' => 'لا يمكن إضافة نقاط لمهمة لم يتم إكمالها بعد. يرجى التأكد من تسليم المستخدم للمهمة أولاً.',
                ], 400);
            }

            if ($task->pointsTransactions()->where('type', 'add')->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'تم إضافة نقاط لهذه المهمة مسبقاً.',
                ], 400);
            }
        }

        $transaction = PointsTransaction::create([
            'user_id' => $request->user_id,
            'points' => $request->points,
            'type' => $request->type,
            'reason' => $request->reason,
            'task_id' => $request->task_id,
            'created_by' => $request->user()->id,
        ]);

        if ($request->type === 'add') {
            $user->increment('points', $request->points);
            $message = 'تم إضافة ' . $request->points . ' نقطة للمستخدم ' . $user->name;

            $user->notifications()->create([
                'type' => 'points_added',
                'data' => [
                    'points' => $request->points,
                    'reason' => $request->reason,
                    'task_title' => isset($task) ? $task->title : null,
                    'admin_name' => $request->user()->name,
                ],
            ]);
        } else {
            $user->decrement('points', $request->points);
            $message = 'تم خصم ' . $request->points . ' نقطة من المستخدم ' . $user->name;

            $user->notifications()->create([
                'type' => 'points_deducted',
                'data' => [
                    'points' => $request->points,
                    'reason' => $request->reason,
                    'task_title' => isset($task) ? $task->title : null,
                    'admin_name' => $request->user()->name,
                ],
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => [
                'transaction' => $transaction->load('user', 'creator'),
                'user_points' => $user->fresh()->points,
            ],
        ]);
    }

    public function getUserPoints(User $user): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'points' => $user->points,
                'name' => $user->name,
            ],
        ]);
    }
}

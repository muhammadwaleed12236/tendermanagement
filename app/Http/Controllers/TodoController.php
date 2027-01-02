<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Todo;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TodoController extends Controller
{
    public const TASK_TYPES = [
        'tender' => 'Tender',
        'billing' => 'Billing',
        'follow_up' => 'Follow-up',
        'tax' => 'Tax',
        'admin' => 'Admin',
        'general' => 'General',
    ];

    private function syncOverdueTasks(): void
    {
        Todo::where('is_completed', false)
            ->where('status', '!=', 'completed')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', Carbon::today())
            ->where('status', '!=', 'overdue')
            ->update(['status' => 'overdue']);
    }

    private function authorizeAccess(Todo $todo): void
    {
        $user = Auth::user();
        if (!$user->isAdmin() && (int) $todo->created_by !== (int) $user->id && (int) $todo->assigned_to !== (int) $user->id) {
            abort(403, 'Unauthorized access to this task.');
        }
    }

    public function index(Request $request)
    {
        $this->syncOverdueTasks();

        $status = $request->query('status', 'all');
        $priority = $request->query('priority', 'all');
        $type = $request->query('type', $request->query('category', 'all'));
        $search = $request->query('search');

        // Base filtered query (Type, Priority, Search + Role Visibility) so summary counts reflect active filters (PDF Section 4)
        $baseQuery = Todo::with(['creator', 'assignee', 'completer'])
            ->visibleTo(Auth::user());

        if ($type && $type !== 'all') {
            $typeMap = match ($type) {
                'billing' => ['billing', 'bill_invoice'],
                'follow_up' => ['follow_up', 'quotation'],
                'admin' => ['admin', 'cheque_agpr'],
                default => [$type],
            };
            $baseQuery->whereIn('category', $typeMap);
        }

        if ($priority && $priority !== 'all') {
            $baseQuery->where('priority', $priority);
        }

        if ($search) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('remarks', 'like', "%{$search}%");
            });
        }

        $counts = [
            'all' => (clone $baseQuery)->count(),
            'completed' => (clone $baseQuery)->completed()->count(),
            'in_progress' => (clone $baseQuery)->where('status', 'in_progress')->where('is_completed', false)->count(),
            'pending' => (clone $baseQuery)->where('status', 'pending')->where('is_completed', false)->count(),
            'overdue' => (clone $baseQuery)->overdue()->count(),
        ];

        $tableQuery = clone $baseQuery;
        if ($status && $status !== 'all') {
            if ($status === 'completed') {
                $tableQuery->completed();
            } elseif ($status === 'overdue') {
                $tableQuery->overdue();
            } elseif ($status === 'in_progress') {
                $tableQuery->where('status', 'in_progress')
                    ->where('is_completed', false)
                    ->where(function ($q) {
                        $q->whereNull('due_date')->orWhereDate('due_date', '>=', Carbon::today());
                    });
            } elseif ($status === 'pending') {
                $tableQuery->where('status', 'pending')
                    ->where('is_completed', false)
                    ->where(function ($q) {
                        $q->whereNull('due_date')->orWhereDate('due_date', '>=', Carbon::today());
                    });
            }
        }

        $todos = $tableQuery
            ->orderByRaw("CASE
                WHEN status = 'overdue' THEN 1
                WHEN status = 'in_progress' THEN 2
                WHEN status = 'pending' THEN 3
                ELSE 4 END")
            ->orderByRaw("CASE
                WHEN priority = 'urgent' THEN 1
                WHEN priority = 'high' THEN 2
                WHEN priority = 'medium' THEN 3
                ELSE 4 END")
            ->orderBy('due_date', 'asc')
            ->orderByDesc('id')
            ->paginate(5)
            ->withQueryString();

        $taskTypes = self::TASK_TYPES;

        return view('todos.index', compact(
            'todos',
            'counts',
            'status',
            'priority',
            'type',
            'search',
            'taskTypes'
        ));
    }

    private function widenTodoColumnsForMysql(): void
    {
        $driver = DB::getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true) && Schema::hasTable('todos')) {
            DB::statement("ALTER TABLE `todos` MODIFY COLUMN `category` VARCHAR(50) NOT NULL DEFAULT 'general'");
            DB::statement("ALTER TABLE `todos` MODIFY COLUMN `priority` VARCHAR(30) NOT NULL DEFAULT 'medium'");
            if (Schema::hasColumn('todos', 'status')) {
                DB::statement("ALTER TABLE `todos` MODIFY COLUMN `status` VARCHAR(30) NOT NULL DEFAULT 'pending'");
            }
        }
    }

    public function create()
    {
        $todo = null;
        $taskTypes = self::TASK_TYPES;
        $users = User::orderBy('name')->get(['id', 'name', 'role']);

        return view('todos.form', compact('todo', 'taskTypes', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'category' => 'required|in:tender,billing,follow_up,tax,admin,general,quotation,bill_invoice,cheque_agpr',
            'priority' => 'required|in:high,medium,low,urgent',
            'status' => 'required|in:pending,in_progress,completed',
            'create_date' => 'nullable|date',
            'due_date' => 'required|date',
            'description' => 'nullable|string|max:2000',
            'remarks' => 'nullable|string|max:2000',
        ]);

        $dupWarning = Todo::where('title', $validated['title'])
            ->whereDate('due_date', $validated['due_date'])
            ->exists();

        $isCompleted = $validated['status'] === 'completed';
        $dueDate = Carbon::parse($validated['due_date']);
        $effectiveStatus = $isCompleted
            ? 'completed'
            : ($dueDate->lt(Carbon::today()) ? 'overdue' : $validated['status']);

        $attributes = [
            'title' => $validated['title'],
            'category' => $validated['category'],
            'priority' => $validated['priority'],
            'status' => $effectiveStatus,
            'due_date' => $validated['due_date'],
            'assigned_to' => Auth::id(),
            'description' => $validated['description'] ?? null,
            'remarks' => $validated['remarks'] ?? null,
            'is_completed' => $isCompleted,
            'completed_at' => $isCompleted ? Carbon::now() : null,
            'completed_by' => $isCompleted ? Auth::id() : null,
            'created_by' => Auth::id(),
        ];

        try {
            $todo = Todo::create($attributes);
        } catch (QueryException $e) {
            $this->widenTodoColumnsForMysql();
            $todo = Todo::create($attributes);
        }
        if (!empty($validated['create_date'])) {
            $todo->created_at = Carbon::parse($validated['create_date'])->setTimeFrom(Carbon::now());
            $todo->save();
        }

        ActivityLog::record('create', 'Todo', "Created task '{$todo->title}'", $todo);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Task created successfully!', 'todo' => $todo]);
        }

        $redirect = $request->input('action') === 'save_and_add'
            ? redirect()->route('todos.create')
            : redirect()->route('todos.index');

        if ($dupWarning) {
            $redirect->with('warning', 'Note: Another task with the same title and due date already exists.');
        }

        return $redirect->with('success', "Task \"{$todo->title}\" saved successfully.");
    }

    public function edit(Todo $todo)
    {
        $this->authorizeAccess($todo);
        $taskTypes = self::TASK_TYPES;
        $users = User::orderBy('name')->get(['id', 'name', 'role']);

        return view('todos.form', compact('todo', 'taskTypes', 'users'));
    }

    public function update(Request $request, Todo $todo)
    {
        $this->authorizeAccess($todo);

        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'category' => 'required|in:tender,billing,follow_up,tax,admin,general,quotation,bill_invoice,cheque_agpr',
            'priority' => 'required|in:high,medium,low,urgent',
            'status' => 'required|in:pending,in_progress,completed,overdue',
            'create_date' => 'nullable|date',
            'due_date' => 'required|date',
            'description' => 'nullable|string|max:2000',
            'remarks' => 'nullable|string|max:2000',
        ]);

        $isCompleted = $validated['status'] === 'completed';
        $dueDate = Carbon::parse($validated['due_date']);
        $effectiveStatus = $isCompleted
            ? 'completed'
            : ($dueDate->lt(Carbon::today()) ? 'overdue' : ($validated['status'] === 'overdue' ? 'pending' : $validated['status']));

        $attributes = [
            'title' => $validated['title'],
            'category' => $validated['category'],
            'priority' => $validated['priority'],
            'status' => $effectiveStatus,
            'due_date' => $validated['due_date'],
            'assigned_to' => $todo->assigned_to ?: Auth::id(),
            'description' => $validated['description'] ?? null,
            'remarks' => $validated['remarks'] ?? null,
            'is_completed' => $isCompleted,
            'completed_at' => $isCompleted ? ($todo->completed_at ?: Carbon::now()) : null,
            'completed_by' => $isCompleted ? ($todo->completed_by ?: Auth::id()) : null,
        ];

        try {
            $todo->update($attributes);
        } catch (QueryException $e) {
            $this->widenTodoColumnsForMysql();
            $todo->update($attributes);
        }
        if (!empty($validated['create_date'])) {
            $todo->created_at = Carbon::parse($validated['create_date'])->setTimeFrom($todo->created_at ?: Carbon::now());
            $todo->save();
        }

        ActivityLog::record('update', 'Todo', "Updated task '{$todo->title}'", $todo);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Task updated successfully!', 'todo' => $todo]);
        }

        return redirect()->route('todos.index')->with('success', "Task \"{$todo->title}\" updated successfully.");
    }

    public function toggleComplete(Request $request, Todo $todo)
    {
        $this->authorizeAccess($todo);

        $todo->is_completed = !$todo->is_completed;
        $todo->status = $todo->is_completed
            ? 'completed'
            : ($todo->due_date && $todo->due_date->lt(Carbon::today()) ? 'overdue' : 'pending');
        $todo->completed_at = $todo->is_completed ? Carbon::now() : null;
        $todo->completed_by = $todo->is_completed ? Auth::id() : null;
        $todo->save();

        ActivityLog::record('update', 'Todo', ($todo->is_completed ? 'Completed' : 'Reopened') . " task '{$todo->title}'", $todo);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'is_completed' => $todo->is_completed,
                'status' => $todo->status,
            ]);
        }

        return redirect()->back()->with('success', 'Task status updated.');
    }

    public function destroy(Request $request, Todo $todo)
    {
        $this->authorizeAccess($todo);

        $title = $todo->title;
        $todo->delete();

        ActivityLog::record('delete', 'Todo', "Deleted task '{$title}'", null);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Task deleted successfully.']);
        }

        return redirect()->route('todos.index')->with('success', "Task \"{$title}\" removed.");
    }

    public function bulkDestroy(Request $request)
    {
        $ids = collect($request->input('ids', []))
            ->map(fn ($v) => (int) $v)
            ->filter(fn ($v) => $v > 0)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return back()->with('error', 'Please select at least one task to delete.');
        }

        $todos = Todo::whereIn('id', $ids->all())->get();
        $deletedCount = 0;

        foreach ($todos as $todo) {
            $this->authorizeAccess($todo);
            $todo->delete();
            $deletedCount++;
        }

        if ($deletedCount > 0) {
            ActivityLog::record('delete', 'Todo', "Bulk deleted {$deletedCount} task(s).", null);
        }

        return redirect()->route('todos.index')->with('success', "{$deletedCount} selected task(s) removed.");
    }
}

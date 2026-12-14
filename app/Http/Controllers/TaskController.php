<?php
namespace App\Http\Controllers;
use App\Models\Task;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $statusFilter = $request->query('status');
        $data = Task::with('user')
            ->when($user->role === 'staff', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when($statusFilter, function ($query) use ($statusFilter) {
                $query->where('status', $statusFilter);
            })
            ->orderBy('deadline', 'asc')
            ->get();
        return view('tasks.index', compact('data', 'statusFilter'));
    }
    public function create()
    {
        $staffList = User::where('role', 'staff')->orderBy('name')->get();
        return view('tasks.create', compact('staffList'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', 'in:low,medium,high'],
            'status' => ['required', 'in:todo,in_progress,done'],
            'deadline' => ['nullable', 'date'],
        ]);
        Task::create($validated);
        return redirect()->route('tasks.index')
            ->with('success', 'Tugas baru berhasil ditambahkan.');
    }
    public function edit(Task $task)
    {
        $user = auth()->user();
        if ($user->role === 'staff' && $task->user_id !== $user->id) {
        abort(403, 'Anda tidak berhak mengubah tugas ini.');
        }
        return view('tasks.edit', compact('task'));
    }
}
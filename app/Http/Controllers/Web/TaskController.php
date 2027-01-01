<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Task::with(['user','assignee'])
            ->where(fn($q) => $q->where('user_id', $user->id)->orWhere('assigned_to', $user->id));
        if ($request->filled('status') && in_array($request->status, ['pending','done'], true)) {
            $query->where('status', $request->status);
        }
        if ($request->filled('assigned_to') && ctype_digit((string)$request->assigned_to)) {
            $query->where('assigned_to', (int)$request->assigned_to);
        }
        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(fn($q) => $q->where('title','like',"%{$term}%")->orWhere('description','like',"%{$term}%"));
        }
        $tasks = $query->latest()->paginate(8)->withQueryString();
        $users = User::where('id', '!=', $user->id)->orderBy('name')->get(['id','name','email']);
        $visible = Task::where(fn($q) => $q->where('user_id',$user->id)->orWhere('assigned_to',$user->id));
        $stats = [
            'all' => (clone $visible)->count(),
            'pending' => (clone $visible)->where('status','pending')->count(),
            'done' => (clone $visible)->where('status','done')->count(),
            'created' => (clone $visible)->where('user_id',$user->id)->count(),
        ];
        return view('tasks.index', compact('tasks','users','stats'));
    }

    public function create() { return view('tasks.create', ['users' => User::where('id', '!=', auth()->id())->orderBy('name')->get()]); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'description' => ['nullable','string','max:5000'],
            'assigned_to' => ['nullable','integer','exists:users,id'],
        ]);
        if (!empty($data['assigned_to']) && (int)$data['assigned_to'] === (int)$request->user()->id) {
            return back()->withErrors(['assigned_to' => 'نمی‌توانید وظیفه را به خودتان واگذار کنید.'])->withInput();
        }
        $task = Task::create([
            'title'=>$data['title'], 'description'=>$data['description'] ?? null,
            'user_id'=>$request->user()->id, 'assigned_to'=>$data['assigned_to'] ?? null,
        ]);
        return redirect()->route('tasks.show',$task)->with('success','وظیفه جدید ایجاد شد.');
    }

    public function show(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id || $task->assigned_to === $request->user()->id, 403);
        return view('tasks.show',['task'=>$task->load(['user','assignee'])]);
    }

    public function edit(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 403);
        return view('tasks.edit',['task'=>$task,'users'=>User::where('id', '!=', $request->user()->id)->orderBy('name')->get()]);
    }

    public function update(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 403);
        $data = $request->validate([
            'title'=>['required','string','max:255'], 'description'=>['nullable','string','max:5000'],
            'assigned_to'=>['nullable','integer','exists:users,id'],
        ]);
        if (!empty($data['assigned_to']) && (int)$data['assigned_to'] === (int)$request->user()->id) {
            return back()->withErrors(['assigned_to'=>'نمی‌توانید وظیفه را به خودتان واگذار کنید.'])->withInput();
        }
        $task->update($data);
        return redirect()->route('tasks.show',$task)->with('success','تغییرات ذخیره شد.');
    }

    public function destroy(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 403);
        $task->delete();
        return redirect()->route('dashboard')->with('success','وظیفه حذف شد.');
    }

    public function updateStatus(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id || $task->assigned_to === $request->user()->id, 403);
        $data = $request->validate(['status'=>['required','in:pending,done']]);
        $task->update($data);
        return back()->with('success','وضعیت وظیفه به‌روزرسانی شد.');
    }
}

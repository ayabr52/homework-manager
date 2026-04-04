<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Repositories\TaskRepositoryInterface;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    use AuthorizesRequests;
    protected $tasks;

    public function __construct(TaskRepositoryInterface $tasks)
    {
        $this->tasks = $tasks;
    }

    public function index()
    {
        $tasks = $this->tasks
            ->getUserTasksQuery(auth()->id())
            ->paginate(5);

        $calendarTasks = $this->tasks
            ->getUserTasksForCalendar(auth()->id());

        return view('student.dashboard', compact('tasks', 'calendarTasks'));
    }

    public function store(StoreTaskRequest $request)
    {
        $this->authorize('create', Task::class);
        $this->tasks->createTask([
            'user_id' => auth()->id(),
            'subject' => $request->subject,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'is_done' => false,
        ]);

        return redirect()->route('student.dashboard');
    }

    public function edit($id)
    {
        $task = $this->tasks->findTask($id);

        $this->authorize('update', $task);

        return view('student.tasks.edit', compact('task'));
    }

    public function update(UpdateTaskRequest $request, $id)
    {
        $task = $this->tasks->findTask($id);

        $this->authorize('update', $task);

        $this->tasks->updateTask($id, $request->validated());

        return redirect()->route('student.dashboard')->with('success', 'تم تعديل الواجب بنجاح');
    }

    public function destroy($id)
    {
        $task = $this->tasks->findTask($id);

        $this->authorize('delete', $task);

        $this->tasks->deleteTask($id);

        return redirect()->route('student.dashboard')->with('success', 'تم حذف الواجب');
    }

    public function calendarTasks()
    {
        $tasks = Task::where('student_id', auth()->id())->get();

        return $tasks->map(function ($task) {
            return [
                'title' => $task->title,
                'start' => $task->due_date,
                'color' => '#4f46e5'
            ];
        });
    }
}

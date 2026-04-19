<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Repositories\TaskRepositoryInterface;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TaskController extends Controller
{
    use AuthorizesRequests;

    /**
     * The task repository instance.
     *
     * @var \App\Repositories\TaskRepositoryInterface
     */
    protected $tasks;

    /**
     * Inject the task repository.
     *
     * @param  \App\Repositories\TaskRepositoryInterface  $tasks
     */
    public function __construct(TaskRepositoryInterface $tasks)
    {
        $this->tasks = $tasks;
    }

    /**
     * Display the user's tasks for both table and calendar views.
     *
     * Retrieves:
     * - Paginated tasks for the table.
     * - All tasks (non-paginated) for the calendar.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // للجدول (paginate)
        $tasks = $this->tasks
            ->getUserTasksQuery(auth()->id())
            ->paginate(5);

        // للتقويم (بدون paginate)
        $calendarTasks = $this->tasks
            ->getUserTasksForCalendar(auth()->id());

        return view('student.dashboard', compact('tasks', 'calendarTasks'));
    }

    /**
     * Store a newly created task for the authenticated user.
     *
     * Uses a Form Request for validation and applies authorization
     * through the Task policy.
     *
     * @param  \App\Http\Requests\StoreTaskRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreTaskRequest $request)
    {
        $this->authorize('create', Task::class);

        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['is_done'] = false;

        $this->tasks->createTask($data);

        return redirect()->route('student.dashboard')
            ->with('success', 'تم إضافة المهمة بنجاح');
    }

    /**
     * Show the form for editing a specific task.
     *
     * Ensures the authenticated user is authorized to update the task.
     *
     * @param  int  $id  The ID of the task.
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $task = $this->tasks->findTask($id);

        $this->authorize('update', $task);

        return view('student.tasks.edit', compact('task'));
    }

    /**
     * Update the specified task.
     *
     * Uses a Form Request for validation and checks authorization
     * through the Task policy.
     *
     * @param  \App\Http\Requests\UpdateTaskRequest  $request
     * @param  int  $id  The ID of the task.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateTaskRequest $request, $id)
    {
        $task = $this->tasks->findTask($id);

        $this->authorize('update', $task);

        $this->tasks->updateTask($id, $request->validated());

        return redirect()->route('student.dashboard')
            ->with('success', 'تم تعديل المهمة بنجاح');
    }

    /**
     * Remove the specified task from storage.
     *
     * Ensures the authenticated user is authorized to delete the task
     * before performing the deletion.
     *
     * @param  int  $id  The ID of the task.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $task = $this->tasks->findTask($id);

        $this->authorize('delete', $task);

        $this->tasks->deleteTask($id);

        return redirect()->route('student.dashboard')
            ->with('success', 'تم حذف المهمة');
    }
}

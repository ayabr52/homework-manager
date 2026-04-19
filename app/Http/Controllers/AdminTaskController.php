<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class AdminTaskController extends Controller
{
    /**
     * Display a paginated list of all tasks with their associated students.
     *
     * Loads tasks along with the related student model and paginates the results.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $tasks = Task::with('student')->paginate(10);

        return view('admin.tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new task for a specific student.
     *
     * @param  int  $studentId  The ID of the student.
     * @return \Illuminate\View\View
     */
    public function create($studentId)
    {
        $student = User::findOrFail($studentId);
        return view('admin.tasks.create', compact('student'));
    }

    /**
     * Display the details of a specific task.
     *
     * Loads the task along with its associated student.
     *
     * @param  int  $id  The ID of the task.
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $task = Task::with('student')->findOrFail($id);
        return view('admin.tasks.show', compact('task'));
    }

    /**
     * Store a newly created task for a specific student.
     *
     * Validates the request, ensures date consistency, and creates a new task.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $studentId  The ID of the student.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request, $studentId)
    {
        $request->validate([
            'subject'     => 'required|string|max:255',
            'description' => 'required|string',
            'start_at'    => 'required|date',
            'end_at'      => 'required|date|after_or_equal:start_at',
        ]);

        Task::create([
            'subject'     => $request->subject,
            'description' => $request->description,
            'start_at'    => $request->start_at,
            'end_at'      => $request->end_at,
            'user_id'     => $studentId,
            'is_done'     => 0,
        ]);

        return redirect()->route('admin.students.tasks', $studentId)
            ->with('success', 'تم إنشاء المهمة بنجاح');
    }

    /**
     * Show the form for editing a specific task belonging to a student.
     *
     * Ensures the task belongs to the given student before allowing editing.
     *
     * @param  int  $studentId  The ID of the student.
     * @param  int  $taskId     The ID of the task.
     * @return \Illuminate\View\View
     */
    public function edit($studentId, $taskId)
    {
        $task = Task::where('id', $taskId)
            ->where('user_id', $studentId)
            ->firstOrFail();

        $student = User::findOrFail($studentId);

        return view('admin.tasks.edit', compact('task', 'student'));
    }

    /**
     * Update the specified task belonging to a student.
     *
     * Validates the request, ensures date consistency, and updates the task.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $studentId  The ID of the student.
     * @param  int  $taskId     The ID of the task.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $studentId, $taskId)
    {
        $request->validate([
            'subject'     => 'required|string|max:255',
            'description' => 'required|string',
            'start_at'    => 'required|date',
            'end_at'      => 'required|date|after_or_equal:start_at',
            'is_done'     => 'required|boolean',
        ]);

        $task = Task::where('id', $taskId)
            ->where('user_id', $studentId)
            ->firstOrFail();

        $task->update([
            'subject'     => $request->subject,
            'description' => $request->description,
            'start_at'    => $request->start_at,
            'end_at'      => $request->end_at,
            'is_done'     => $request->is_done,
        ]);

        return redirect()->route('admin.students.tasks', $studentId)
            ->with('success', 'تم تحديث المهمة بنجاح');
    }

    /**
     * Remove the specified task belonging to a student.
     *
     * Ensures the task belongs to the student before deleting it.
     *
     * @param  int  $studentId  The ID of the student.
     * @param  int  $taskId     The ID of the task.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($studentId, $taskId)
    {
        $task = Task::where('id', $taskId)
            ->where('user_id', $studentId)
            ->firstOrFail();

        $task->delete();

        return back()->with('success', 'تم حذف المهمة بنجاح');
    }
}

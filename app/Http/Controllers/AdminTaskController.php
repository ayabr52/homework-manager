<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;


class AdminTaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with('student')->paginate(10);

        return view('admin.tasks.index', compact('tasks'));
    }
    public function create($studentId)
    {
        $student = User::findOrFail($studentId);
        return view('admin.tasks.create', compact('student'));
    }

    public function show($id)
    {
        $task = Task::with('student')->findOrFail($id);
        return view('admin.tasks.show', compact('task'));
    }



    public function store(Request $request, $studentId)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'required|date',
        ]);

        Task::create([
            'subject' => $request->subject,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'user_id' => $studentId,
            'is_done' => 0,
        ]);

        return redirect()->route('admin.students.tasks', $studentId)
            ->with('success', 'تم إنشاء المهمة بنجاح');
    }




    public function edit($id)
    {
        $task = Task::findOrFail($id);
        return view('admin.tasks.edit', compact('task'));
    }



    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        $task->update([
            'subject' => $request->subject,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'is_done' => $request->is_done,
        ]);

        // نجيب ID الطالب المرتبط بالمهمة
        $studentId = $task->user_id;

        // نرجع لصفحة مهام الطالب
        return redirect()->route('admin.students.tasks', $studentId)
            ->with('success', 'تم تحديث المهمة بنجاح');
    }




    public function destroy($id)
    {
        Task::findOrFail($id)->delete();

        return back()->with('success', 'تم حذف المهمة بنجاح');
    }
}

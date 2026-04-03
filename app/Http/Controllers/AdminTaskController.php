<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;


class AdminTaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with('student')->get();

        return view('admin.tasks.index', compact('tasks'));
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

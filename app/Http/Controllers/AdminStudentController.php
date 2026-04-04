<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminStudentController extends Controller
{
    public function index()
    {
        $query = User::where('role', 'student');

        $students = $query->withCount('tasks')->paginate(10);

        return view('admin.students.index', compact('students'));
    }



    public function tasks($id)
    {
        $student = User::findOrFail($id);
        $tasks = $student->tasks;

        return view('admin.students.tasks', compact('student', 'tasks'));
    }

    public function search(Request $request)
    {
        $students = User::where('role', 'student')
            ->where('name', 'LIKE', '%' . $request->search . '%')
            ->withCount('tasks')
            ->get(); // لاحظي: بدون paginate

        return response()->json($students);
    }



    // صفحة إنشاء طالب جديد
    public function create()
    {
        return view('admin.students.create');
    }

    // حفظ طالب جديد
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'student', // إذا عندك roles
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', 'تم إضافة الطالب بنجاح');
    }

    // صفحة تعديل طالب
    public function edit($id)
    {
        $student = User::findOrFail($id);
        return view('admin.students.edit', compact('student'));
    }

    // تحديث بيانات الطالب
    public function update(Request $request, $id)
    {
        $student = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $student->id,
        ]);

        $student->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', 'تم تحديث بيانات الطالب');
    }

    // حذف طالب
    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return redirect()->route('admin.students.index')
            ->with('success', 'تم حذف الطالب');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminStudentController extends Controller
{
    public function index()
    {
        $students = User::withCount('tasks')->get();

        return view('admin.students.index', compact('students'));
    }

    public function tasks($id)
    {
        $student = User::findOrFail($id);
        $tasks = $student->tasks;

        return view('admin.students.tasks', compact('student', 'tasks'));
    }
}

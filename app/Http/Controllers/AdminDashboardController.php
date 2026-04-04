<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Task;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'studentsCount' => User::where('role', 'student')->count(),
            'tasksCount'    => Task::count(),
            'students'      => User::where('role', 'student')
                ->withCount('tasks')
                ->paginate(10),
        ]);
    }
}

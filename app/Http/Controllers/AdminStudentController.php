<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminStudentController extends Controller
{
    /**
     * Display a paginated list of all students with their tasks count.
     *
     * Retrieves users with the role "student" and loads the number of tasks
     * assigned to each student. Results are paginated.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $query = User::where('role', 'student');

        $students = $query->withCount('tasks')->paginate(10);

        return view('admin.students.index', compact('students'));
    }

    /**
     * Display all tasks belonging to a specific student.
     *
     * @param  int  $id  The ID of the student.
     * @return \Illuminate\View\View
     */
    public function tasks($id)
    {
        $student = User::findOrFail($id);
        $tasks = $student->tasks;

        return view('admin.students.tasks', compact('student', 'tasks'));
    }

    /**
     * Search for students by name (AJAX).
     *
     * Returns a JSON response containing all matching students
     * along with their tasks count.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(Request $request)
    {
        $students = User::where('role', 'student')
            ->where('name', 'LIKE', '%' . $request->search . '%')
            ->withCount('tasks')
            ->get();

        return response()->json($students);
    }

    /**
     * Show the form for creating a new student.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('admin.students.create');
    }

    /**
     * Store a newly created student in the database.
     *
     * Validates the request, hashes the password, and creates a new student user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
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
            'role'     => 'student',
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', 'تم إضافة الطالب بنجاح');
    }

    /**
     * Show the form for editing an existing student.
     *
     * @param  int  $id  The ID of the student.
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $student = User::findOrFail($id);
        return view('admin.students.edit', compact('student'));
    }

    /**
     * Update the specified student's information.
     *
     * Validates the request and updates the student's name and email.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id  The ID of the student.
     * @return \Illuminate\Http\RedirectResponse
     */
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

    /**
     * Remove the specified student from the database.
     *
     * Deletes the student record permanently.
     *
     * @param  int  $id  The ID of the student.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return redirect()->route('admin.students.index')
            ->with('success', 'تم حذف الطالب');
    }
}

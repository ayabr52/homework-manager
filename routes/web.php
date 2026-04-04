<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminStudentController;
use App\Http\Controllers\AdminTaskController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

/*-------------------- Public Routes -------------------*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/* ------------------------------ Authentication Routes -------------------------- */
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*---------------------
    | Student Task Routes
    ----------------------*/
    Route::get('/student/dashboard', [TaskController::class, 'index'])->name('student.dashboard');

    // CRUD (For all admin and student )
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    // Calendar Routs
    Route::get('/student/tasks', [TaskController::class, 'calendarTasks']);

});

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    /*--------------------
    ------------------------------------ Student Route -----------
    ---------------------*/
    Route::get('/students/create', [AdminStudentController::class, 'create'])->name('students.create');
    Route::post('/students/store', [AdminStudentController::class, 'store'])->name('students.store');

    Route::get('/students/{id}/edit', [AdminStudentController::class, 'edit'])->name('students.edit');
    Route::put('/students/{id}', [AdminStudentController::class, 'update'])->name('students.update');

    Route::delete('/students/{id}', [AdminStudentController::class, 'destroy'])->name('students.delete');



    // Students
    Route::get('/students/index', [AdminStudentController::class, 'index'])->name('students.index');
    Route::get('/students/search', [AdminStudentController::class, 'search'])->name('students.search');


    // add task from admin
    Route::post('/tasks/{studentId}', [AdminTaskController::class, 'store'])->name('tasks.store');

    // Student Tasks
    Route::get('/student/{id}/tasks', [AdminStudentController::class, 'tasks'])->name('students.tasks');

    // Settings
    Route::get('/settings', function () {
        return view('admin.settings');
    })->name('settings');

    Route::get('/tasks/{id}', [AdminTaskController::class, 'show'])->name('tasks.show');

    // حذف مهمة
    Route::delete('/tasks/{id}', [AdminTaskController::class, 'destroy'])->name('tasks.delete');
    // تعديل مهمة
    Route::get('/tasks/{id}/edit', [AdminTaskController::class, 'edit'])->name('tasks.edit');
    // تحديث مهمة
    Route::put('/tasks/{id}', [AdminTaskController::class, 'update'])->name('tasks.update');
    // صفحة إنشاء مهمة جديدة
    Route::get('/tasks/create/{studentId}', [AdminTaskController::class, 'create'])->name('tasks.create');

    // عرض المهام
    Route::get('/tasks', [AdminTaskController::class, 'index'])->name('tasks.index');
});





require __DIR__ . '/auth.php';

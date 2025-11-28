<?php
use App\Models\Student;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

// Students Routes
Route::get('/students', function () {
    $students = Student::all();
    return view('students.index', compact('students'));
});

Route::resource('students', StudentController::class);

// Courses Routes
Route::get('/courses', function () {
    $courses = Course::all();
    return view('courses.index', compact('courses'));
});

Route::resource('courses', CourseController::class);

require __DIR__.'/settings.php';
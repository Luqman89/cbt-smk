<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\CoursePegawaiController;
use App\Http\Controllers\CourseQuestionController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\PegawaiAnswerController;
use App\Http\Controllers\ProfileController;
use App\Models\Course;
use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('dashboard')->name('dashboard.')->group(function() {

        Route::resource('courses', CourseController::class)
        ->middleware('role:admin');

        Route::get('/Course/question/create/{course}', [CourseQuestionController::class, 'create'])
        ->middleware('role:admin')
        ->name('course.create.question');

        Route::post('/Course/question/save/{course}', [CourseQuestionController::class, 'store'])
        ->middleware('role:admin')
        ->name('course.create.question.store');

        Route::resource('course_questions', CourseQuestionController::class)
        ->middleware('role:admin');

        Route::get('/course/pegawai/show/{course}', [CoursePegawaiController::class, 'index'])
        ->middleware('role:admin')
        ->name('course.course_pegawai.index');

        Route::get('/course/pegawai/create/{course}', [CoursePegawaiController::class, 'create'])
        ->middleware('role:admin')
        ->name('course.course_pegawai.create');

        Route::post('/course/pegawai/save/{course}', [CoursePegawaiController::class, 'store'])
        ->middleware('role:admin')
        ->name('course.course_pegawai.store');


        Route::get('/learning/finished/{course}', [LearningController::class, 'learning_finished'])
        ->middleware('role:pegawai')
        ->name('learning.finished.course');

        Route::get('/learning/rapport/{course}', [LearningController::class, 'learning_rapport'])
        ->middleware('role:pegawai')
        ->name('learning.rapport.course');

        //Menampilkan beberapa kelas yang telah diberikan
        Route::get('/learning', [LearningController::class, 'index'])
        ->middleware('role:pegawai')
        ->name('learning.index');

        Route::get('/learning/{course}/{question}', [LearningController::class, 'learning'])
        ->middleware('role:pegawai')
        ->name('learning.course');

        Route::post('/learning/{course}/{question}', [PegawaiAnswerController::class, 'store'])
        ->middleware('role:pegawai')
        ->name('learning.course.answer.store');
    });
});

require __DIR__.'/auth.php';

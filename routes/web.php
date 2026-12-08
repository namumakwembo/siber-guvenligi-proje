<?php

use App\Enums\UserRole;
use App\Http\Controllers\StudentExamController;
use App\Http\Controllers\TeacherExamController;
use App\Livewire\Student\TakeExam;
use App\Livewire\Teacher\CreateExam;
use App\Livewire\Teacher\ReviewSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'cache.headers:private;no_store'])->group(function (): void {
    Route::get('/', function (Request $request) {
        return redirect()->route($request->user()->role === UserRole::Teacher ? 'teacher.exams.index' : 'student.exams.index');
    })->name('dashboard');

    Route::get('/ogretmen/sinavlar', [TeacherExamController::class, 'index'])->name('teacher.exams.index');
    Route::livewire('/ogretmen/sinavlar/yeni', CreateExam::class)->name('teacher.exams.create');
    Route::get('/ogretmen/sinavlar/{exam}', [TeacherExamController::class, 'show'])->name('teacher.exams.show');
    Route::livewire('/ogretmen/teslimler/{submission}', ReviewSubmission::class)->name('teacher.submissions.review');

    Route::get('/ogrenci/sinavlar', [StudentExamController::class, 'index'])->name('student.exams.index');
    Route::livewire('/ogrenci/sinavlar/{exam}', TakeExam::class)->name('student.exams.take');
    Route::get('/ogrenci/teslimler/{submission}', [StudentExamController::class, 'submission'])->name('student.submissions.show');
});

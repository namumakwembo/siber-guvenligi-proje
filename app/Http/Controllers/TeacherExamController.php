<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TeacherExamController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Exam::class);

        $exams = Exam::query()->where('teacher_id', $request->user()->id)
            ->with('question')->latest('id')->get();

        return view('teacher.exams.index', compact('exams'));
    }

    public function show(Exam $exam): View
    {
        Gate::authorize('view', $exam);

        $exam->load('question');
        $submissions = $exam->question->submissions()
            ->select('id', 'question_id', 'student_id', 'published_at', 'created_at')
            ->with('student:id,name')->latest('id')->get();

        return view('teacher.exams.show', compact('exam', 'submissions'));
    }
}

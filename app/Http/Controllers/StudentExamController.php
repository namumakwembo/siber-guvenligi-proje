<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class StudentExamController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('take', Exam::class);

        $exams = Exam::query()->with(['question.submissions' => fn ($query) => $query
            ->where('student_id', $request->user()->id)
            ->select('id', 'question_id', 'published_at')])->latest('id')->get();

        return view('student.exams.index', compact('exams'));
    }

    public function submission(Submission $submission): View
    {
        Gate::authorize('view', $submission);

        $question = $submission->question;
        $grade = $submission->published_at ? $submission->final_grade : null;

        return view('student.exams.submission', [
            'examTitle' => $question->exam->title,
            'prompt' => $question->prompt,
            'maxPoints' => $question->maxPoints(),
            'answer' => $submission->answer,
            'submittedAt' => $submission->created_at,
            'publishedAt' => $submission->published_at,
            'points' => $grade['total'] ?? null,
            'feedback' => array_column($grade['criteria'] ?? [], 'feedback'),
        ]);
    }
}

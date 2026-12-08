<?php

namespace App\Livewire\Student;

use App\Models\Exam;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Sınavı yanıtla')]
class TakeExam extends Component
{
    #[Locked]
    public int $examId;

    public string $answer = '';

    public function mount(Exam $exam): void
    {
        $this->examId = $exam->id;
    }

    public function submitAnswer(): void
    {
        $exam = $this->exam();
        $data = $this->validate(['answer' => ['required', 'string', 'max:8000']]);

        $submission = $exam->question->submissions()->firstOrCreate(
            ['student_id' => Auth::id()],
            ['answer' => trim($data['answer'])],
        );

        session()->flash('status', $submission->wasRecentlyCreated
            ? 'Cevabınız başarıyla teslim edildi.'
            : 'Bu sınav için daha önce bir cevap teslim ettiniz.');
        $this->redirectRoute('student.submissions.show', $submission);
    }

    public function render(): View
    {
        $exam = $this->exam();
        $submission = $exam->question->submissions()->where('student_id', Auth::id())->first(['id']);

        return view('livewire.student.take-exam', compact('exam', 'submission'));
    }

    private function exam(): Exam
    {
        Gate::authorize('take', Exam::class);

        return Exam::query()->with('question')->findOrFail($this->examId);
    }
}

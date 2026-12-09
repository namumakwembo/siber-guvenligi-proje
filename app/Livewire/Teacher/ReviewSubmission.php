<?php

namespace App\Livewire\Teacher;

use App\Models\Submission;
use App\Services\OpenAiGrader;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Cevabı değerlendir')]
class ReviewSubmission extends Component
{
    #[Locked]
    public int $submissionId;

    #[Locked]
    public ?string $suggestionFingerprint = null;

    public ?string $suggestionNotice = null;

    private bool $revealCompletedSteps = false;

    public function mount(Submission $submission): void
    {
        Gate::authorize('review', $submission);
        $this->submissionId = $submission->id;
    }

    public function requestSuggestion(OpenAiGrader $grader): void
    {
        $submission = $this->submission();
        $this->suggestionNotice = null;
        $this->resetValidation('grade');

        if ($submission->published_at || $submission->ai_suggestion) {
            return;
        }

        if (! $grader->isConfigured()) {
            $this->suggestionNotice = 'OpenAI anahtarı yapılandırılmadı. Anahtarı ekledikten sonra tekrar deneyin.';

            return;
        }

        $lock = Cache::lock('exam-grading:suggestion:'.$submission->id, 60);

        if (! $lock->get()) {
            $this->suggestionNotice = 'Öneri isteği işleniyor. Biraz sonra sayfayı yenileyin.';

            return;
        }

        try {
            $submission->refresh();

            if ($submission->published_at || $submission->ai_suggestion) {
                return;
            }

            $this->streamSuggestionStep(1);
            $suggestion = $grader->suggest(
                $submission,
                fn () => $this->streamSuggestionStep(2),
            );

            if ($suggestion === null) {
                $this->suggestionNotice = 'Öneri alınamadı. Tekrar deneyin.';

                return;
            }

            $this->streamSuggestionStep(3);
            $submission->recordSuggestion($suggestion);
            $this->revealCompletedSteps = true;
        } finally {
            $lock->release();
        }
    }

    public function resetSuggestion(): void
    {
        $submission = $this->reviewedSubmission();

        if ($submission->ai_suggestion !== null && ! $submission->removeSuggestion()) {
            $this->reportChangedReview($submission->refresh());
        }

        $this->suggestionNotice = null;
        $this->resetValidation('grade');
    }

    public function publish(): void
    {
        $submission = $this->reviewedSubmission();

        $suggestion = $submission->ai_suggestion;

        if ($suggestion === null) {
            throw ValidationException::withMessages(['grade' => 'Notu yayımlamadan önce yapay zekâ önerisi alın.']);
        }

        $grade = ['criteria' => $suggestion['criteria'], 'total' => $suggestion['total']];

        if (! $submission->publish($grade, Auth::user())) {
            $this->reportChangedReview($submission->refresh());
        }

        session()->flash('status', 'Not yayımlandı. Öğrenci artık sonucunu görebilir.');
        $this->redirectRoute('teacher.submissions.review', $submission);
    }

    public function render(): View
    {
        $submission = $this->submission();
        $this->suggestionFingerprint = $submission->suggestionFingerprint();

        return view('livewire.teacher.review-submission', [
            'submission' => $submission,
            'revealCompletedSteps' => $this->revealCompletedSteps,
        ]);
    }

    private function streamSuggestionStep(int $activeStep): void
    {
        if (! app()->runningInConsole()) {
            $this->stream(
                name: 'suggestion-progress',
                content: view('livewire.teacher.suggestion-steps', ['activeStep' => $activeStep])->render(),
                replace: true,
            );
        }
    }

    private function submission(): Submission
    {
        $submission = Submission::query()->with(['question.exam', 'student:id,name'])->findOrFail($this->submissionId);
        Gate::authorize('review', $submission);

        return $submission;
    }

    private function reviewedSubmission(): Submission
    {
        $submission = $this->submission();

        if ($submission->published_at || $submission->suggestionFingerprint() !== $this->suggestionFingerprint) {
            $this->reportChangedReview($submission);
        }

        return $submission;
    }

    private function reportChangedReview(Submission $submission): never
    {
        throw ValidationException::withMessages([
            'grade' => $submission->published_at
                ? 'Bu not zaten yayımlandı.'
                : 'Yapay zekâ sonucu değişti. Güncel sonucu inceleyip tekrar deneyin.',
        ]);
    }
}

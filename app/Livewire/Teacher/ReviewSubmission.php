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

    public array $grade = [];

    public ?string $suggestionNotice = null;

    public function mount(Submission $submission): void
    {
        Gate::authorize('review', $submission);
        $this->submissionId = $submission->id;

        foreach ($submission->question->rubric as $criterion) {
            $this->grade[$criterion['id']] = ['points' => '', 'feedback' => ''];
        }
    }

    public function requestSuggestion(OpenAiGrader $grader): void
    {
        $submission = $this->submission();
        $this->suggestionNotice = null;

        if ($submission->published_at || $submission->ai_suggestion) {
            return;
        }

        if (! $grader->isConfigured()) {
            $this->suggestionNotice = 'OpenAI anahtarı yapılandırılmadı. Elle değerlendirmeye devam edebilirsiniz.';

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

            $suggestion = $grader->suggest($submission);

            if ($suggestion === null) {
                $this->suggestionNotice = 'Öneri alınamadı. Tekrar deneyebilir veya elle değerlendirmeye devam edebilirsiniz.';

                return;
            }

            $submission->recordSuggestion($suggestion);
        } finally {
            $lock->release();
        }
    }

    public function copySuggestion(): void
    {
        $submission = $this->submission();

        if ($submission->published_at || ! $submission->ai_suggestion) {
            return;
        }

        foreach ($submission->ai_suggestion['criteria'] as $result) {
            $this->grade[$result['criterion_id']] = ['points' => $result['points'], 'feedback' => $result['feedback']];
        }

        $this->resetValidation();
        $this->suggestionNotice = 'Öneri forma aktarıldı. Puanları ve geri bildirimleri düzenleyebilirsiniz.';
    }

    public function publish(): void
    {
        $submission = $this->submission();

        if ($submission->published_at) {
            $this->reportAlreadyPublished();
        }

        $rubric = $submission->question->rubric;
        $rules = ['grade' => ['required', 'array:'.implode(',', array_column($rubric, 'id'))]];

        foreach ($rubric as $criterion) {
            $field = 'grade.'.$criterion['id'];
            $rules[$field] = ['required', 'array:points,feedback'];
            $rules[$field.'.points'] = ['required', 'integer', 'between:0,'.$criterion['max_points']];
            $rules[$field.'.feedback'] = ['required', 'string', 'max:1000'];
        }

        $data = $this->validate($rules)['grade'];
        $results = [];

        foreach ($rubric as $criterion) {
            $id = $criterion['id'];
            $results[] = [
                'criterion_id' => $id,
                'points' => (int) $data[$id]['points'],
                'feedback' => trim($data[$id]['feedback']),
            ];
        }

        $grade = ['criteria' => $results, 'total' => array_sum(array_column($results, 'points'))];

        if (! $submission->publish($grade, Auth::user())) {
            $this->reportAlreadyPublished();
        }

        session()->flash('status', 'Not yayımlandı. Öğrenci artık sonucunu görebilir.');
        $this->redirectRoute('teacher.submissions.review', $submission);
    }

    public function render(): View
    {
        return view('livewire.teacher.review-submission', ['submission' => $this->submission()]);
    }

    private function submission(): Submission
    {
        $submission = Submission::query()->with(['question.exam', 'student:id,name'])->findOrFail($this->submissionId);
        Gate::authorize('review', $submission);

        return $submission;
    }

    private function reportAlreadyPublished(): never
    {
        throw ValidationException::withMessages(['grade' => 'Bu not zaten yayımlandı.']);
    }
}

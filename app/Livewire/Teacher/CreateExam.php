<?php

namespace App\Livewire\Teacher;

use App\Models\Exam;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Sınav oluştur')]
class CreateExam extends Component
{
    public string $title = '';

    public string $prompt = '';

    public array $criteria = [['description' => '', 'max_points' => '']];

    public function addCriterion(): void
    {
        Gate::authorize('create', Exam::class);

        if (count($this->criteria) < 10) {
            $this->criteria[] = ['description' => '', 'max_points' => ''];
        }
    }

    public function removeCriterion(int $index): void
    {
        Gate::authorize('create', Exam::class);

        if (count($this->criteria) > 1) {
            unset($this->criteria[$index]);
        }
    }

    public function save(): void
    {
        Gate::authorize('create', Exam::class);

        $data = $this->validate([
            'title' => ['required', 'string', 'max:120'],
            'prompt' => ['required', 'string', 'max:2000'],
            'criteria' => ['required', 'array', 'min:1', 'max:10'],
            'criteria.*' => ['required', 'array:description,max_points'],
            'criteria.*.description' => ['required', 'string', 'max:500'],
            'criteria.*.max_points' => ['required', 'integer', 'between:1,100'],
        ]);

        $rubric = [];

        foreach ($data['criteria'] as $criterion) {
            $rubric[] = [
                'id' => count($rubric) + 1,
                'description' => trim($criterion['description']),
                'max_points' => (int) $criterion['max_points'],
            ];
        }

        $exam = DB::transaction(function () use ($data, $rubric): Exam {
            $exam = Exam::query()->create(['teacher_id' => Auth::id(), 'title' => trim($data['title'])]);
            $exam->question()->create(['prompt' => trim($data['prompt']), 'rubric' => $rubric]);

            return $exam;
        });

        session()->flash('status', 'Sınav oluşturuldu. Öğrenciler artık cevap gönderebilir.');
        $this->redirectRoute('teacher.exams.show', $exam);
    }

    public function render(): View
    {
        Gate::authorize('create', Exam::class);

        return view('livewire.teacher.create-exam');
    }
}

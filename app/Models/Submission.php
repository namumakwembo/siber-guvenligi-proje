<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['student_id', 'answer'])]
class Submission extends Model
{
    protected function casts(): array
    {
        return [
            'ai_suggestion' => 'array',
            'final_grade' => 'array',
            'published_at' => 'datetime',
        ];
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function recordSuggestion(array $suggestion): void
    {
        $this->newQuery()->whereKey($this->getKey())
            ->whereNull('published_at')->whereNull('ai_suggestion')->update([
                'ai_suggestion' => json_encode($suggestion, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
            ]);
    }

    public function publish(array $grade, User $teacher): bool
    {
        return $this->newQuery()->whereKey($this->getKey())->whereNull('published_at')->update([
            'final_grade' => json_encode($grade, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
            'approved_by' => $teacher->getKey(),
            'published_at' => now(),
        ]) === 1;
    }
}

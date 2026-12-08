<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['teacher_id', 'title'])]
class Exam extends Model
{
    public function question(): HasOne
    {
        return $this->hasOne(Question::class);
    }
}

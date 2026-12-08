<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SubmissionPolicy
{
    public function review(User $user, Submission $submission): Response
    {
        return $user->role === UserRole::Teacher && $submission->question->exam->teacher_id === $user->id
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function view(User $user, Submission $submission): Response
    {
        return $user->role === UserRole::Student && $submission->student_id === $user->id
            ? Response::allow()
            : Response::denyAsNotFound();
    }
}

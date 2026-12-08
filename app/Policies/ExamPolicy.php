<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Exam;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ExamPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === UserRole::Teacher;
    }

    public function create(User $user): bool
    {
        return $user->role === UserRole::Teacher;
    }

    public function view(User $user, Exam $exam): Response
    {
        return $this->ownsExam($user, $exam)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function take(User $user): bool
    {
        return $user->role === UserRole::Student;
    }

    private function ownsExam(User $user, Exam $exam): bool
    {
        return $user->role === UserRole::Teacher && $exam->teacher_id === $user->id;
    }
}

<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Exam;
use App\Models\User;
use Database\Seeders\SampleExamSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SampleExamSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_accounts_and_sample_exams_and_can_be_run_again(): void
    {
        $options = ['--class' => SampleExamSeeder::class];
        $this->artisan('db:seed', $options)
            ->expectsQuestion('Öğretmen e-posta adresi', 'Teacher@Example.Test')
            ->expectsQuestion('Öğretmen adı', 'Demo Teacher')
            ->expectsQuestion('Öğretmen parolası (en az 8 karakter)', 'teacher-demo-password')
            ->expectsQuestion('Öğrenci e-posta adresi (atlamak için boş bırakın)', 'student@example.test')
            ->expectsQuestion('Öğrenci adı', 'Demo Student')
            ->expectsQuestion('Öğrenci parolası (en az 8 karakter)', 'student-demo-password')
            ->assertSuccessful()
            ->run();

        $teacher = User::query()->where('email', 'teacher@example.test')->sole();
        $student = User::query()->where('email', 'student@example.test')->sole();
        $this->assertSame(UserRole::Teacher, $teacher->role);
        $this->assertSame(UserRole::Student, $student->role);
        $this->assertTrue(Hash::check('teacher-demo-password', $teacher->password));
        $this->assertTrue(Hash::check('student-demo-password', $student->password));

        $exams = Exam::query()->with('question')->get();
        $this->assertCount(3, $exams);
        foreach ($exams as $exam) {
            $this->assertSame($teacher->id, $exam->teacher_id);
            $this->assertSame(10, $exam->question->maxPoints());
        }

        $question = $exams->first()->question;
        $question->update(['prompt' => 'Öğretmenin güncel sorusu.']);

        $this->artisan('db:seed', $options)
            ->expectsQuestion('Öğretmen e-posta adresi', $teacher->email)
            ->expectsQuestion('Öğrenci e-posta adresi (atlamak için boş bırakın)', '')
            ->assertSuccessful()
            ->run();

        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('exams', 3);
        $this->assertDatabaseCount('questions', 3);
        $this->assertSame('Öğretmenin güncel sorusu.', $question->fresh()->prompt);
        $this->assertSame($teacher->password, $teacher->fresh()->password);
    }

    public function test_it_rejects_using_an_existing_student_as_the_teacher(): void
    {
        $student = User::factory()->create();

        try {
            $this->artisan('db:seed', ['--class' => SampleExamSeeder::class])
                ->expectsQuestion('Öğretmen e-posta adresi', $student->email)
                ->run();

            $this->fail('The seeder accepted a student as the teacher.');
        } catch (ValidationException $exception) {
            $this->assertSame(['Bu e-posta adresi farklı bir role ait.'], $exception->errors()['email']);
        }

        $this->assertSame(UserRole::Student, $student->fresh()->role);
        $this->assertDatabaseCount('exams', 0);
    }
}

<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Exam;
use App\Models\User;
use Database\Seeders\SampleExamSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SampleExamSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_demo_accounts_and_exams_without_input_and_preserves_them_on_retry(): void
    {
        $options = ['--class' => SampleExamSeeder::class, '--force' => true, '--no-interaction' => true];
        $this->assertSame(0, Artisan::call('db:seed', $options));
        preg_match_all('/\|\s+([^\s|]+@sinav\.test)\s+\|\s+([A-Za-z0-9]{20})\s+\|/', Artisan::output(), $matches);
        $passwords = array_combine($matches[1], $matches[2]);
        $this->assertCount(2, $passwords);
        $this->assertCount(2, array_unique($passwords));

        $teacher = User::query()->where('email', 'ogretmen@sinav.test')->sole();
        $student = User::query()->where('email', 'ogrenci@sinav.test')->sole();
        $this->assertSame(UserRole::Teacher, $teacher->role);
        $this->assertSame(UserRole::Student, $student->role);
        $this->assertTrue(Hash::check($passwords[$teacher->email], $teacher->password));
        $this->assertTrue(Hash::check($passwords[$student->email], $student->password));

        $exams = Exam::query()->with('question')->get();
        $this->assertCount(3, $exams);
        foreach ($exams as $exam) {
            $this->assertSame($teacher->id, $exam->teacher_id);
            $this->assertSame(10, $exam->question->maxPoints());
        }

        $question = $exams->first()->question;
        $question->update(['prompt' => 'Öğretmenin güncel sorusu.']);

        $this->assertSame(0, Artisan::call('db:seed', $options));
        foreach ($passwords as $password) {
            $this->assertStringNotContainsString($password, Artisan::output());
        }

        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('exams', 3);
        $this->assertDatabaseCount('questions', 3);
        $this->assertSame('Öğretmenin güncel sorusu.', $question->fresh()->prompt);
        $this->assertSame($teacher->password, $teacher->fresh()->password);
        $this->assertSame($student->password, $student->fresh()->password);
    }

    public function test_it_preserves_an_existing_accounts_role(): void
    {
        $user = User::factory()->create(['email' => 'ogretmen@sinav.test']);

        try {
            Artisan::call('db:seed', ['--class' => SampleExamSeeder::class]);
            $this->fail('The seeder accepted a student as the teacher.');
        } catch (ValidationException $exception) {
            $this->assertSame(['ogretmen@sinav.test adresi farklı bir role ait.'], $exception->errors()['email']);
        }

        $this->assertSame(UserRole::Student, $user->fresh()->role);
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('exams', 0);
    }
}

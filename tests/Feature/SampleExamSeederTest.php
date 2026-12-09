<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Exam;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\SampleExamSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SampleExamSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_uses_the_documented_demo_passwords_and_preserves_exams_on_retry(): void
    {
        $existing = User::factory()->create([
            'email' => 'ogrenci@sinav.test',
            'password' => 'previous-generated-password',
        ]);
        $otherUser = User::factory()->create();

        $options = ['--class' => SampleExamSeeder::class, '--force' => true, '--no-interaction' => true];
        $this->assertSame(0, Artisan::call('db:seed', $options));

        $teacher = User::query()->where('email', 'ogretmen@sinav.test')->sole();
        $student = $existing->fresh();
        foreach (DatabaseSeeder::DEMO_ACCOUNTS as [, $email, $password, $role]) {
            $account = User::query()->where('email', $email)->sole();
            $this->assertSame($role, $account->role);
            $this->assertTrue(Hash::check($password, $account->password));
        }
        $this->assertSame($otherUser->password, $otherUser->fresh()->password);

        $exams = Exam::query()->with('question')->get();
        $this->assertCount(3, $exams);
        foreach ($exams as $exam) {
            $this->assertSame($teacher->id, $exam->teacher_id);
            $this->assertSame(10, $exam->question->maxPoints());
        }

        $question = $exams->first()->question;
        $question->update(['prompt' => 'Öğretmenin güncel sorusu.']);

        $this->assertSame(0, Artisan::call('db:seed', $options));
        $this->assertDatabaseCount('users', 4);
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

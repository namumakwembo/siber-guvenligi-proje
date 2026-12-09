<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Exam;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class SampleExamSeeder extends Seeder
{
    private const EXAMS = [
        'Örnek Sınav - Kimlik Doğrulama' => [
            'prompt' => 'Kimlik doğrulama nedir? Günlük hayattan bir örnek verin.',
            'rubric' => [
                ['id' => 1, 'description' => 'Kimlik doğrulamanın bir kullanıcının kimliğini doğruladığını açıklar.', 'max_points' => 4],
                ['id' => 2, 'description' => 'Parola veya parmak iziyle giriş gibi uygun bir örnek verir.', 'max_points' => 6],
            ],
        ],
        'Örnek Sınav - Parola Güvenliği' => [
            'prompt' => 'Güçlü bir parolanın bir özelliğini yazın. Aynı parolayı farklı hesaplarda kullanmak neden risklidir?',
            'rubric' => [
                ['id' => 1, 'description' => 'Uzunluk veya tahmin edilmesinin güç olması gibi bir özellik belirtir.', 'max_points' => 4],
                ['id' => 2, 'description' => 'Bir hesabın parolası sızarsa aynı parolanın kullanıldığı diğer hesapların risk altında olacağını açıklar.', 'max_points' => 6],
            ],
        ],
        'Örnek Sınav - Kimlik Avı' => [
            'prompt' => 'Şüpheli bir e-postayı fark etmenize yardımcı olacak bir işaret ve böyle bir durumda atacağınız güvenli bir adım yazın.',
            'rubric' => [
                ['id' => 1, 'description' => 'Tanıdık olmayan gönderen adresi veya acil işlem baskısı gibi uygun bir işaret belirtir.', 'max_points' => 4],
                ['id' => 2, 'description' => 'Bağlantıya tıklamadan göndereni bilinen bir kanaldan doğrulamak gibi güvenli bir adım önerir.', 'max_points' => 6],
            ],
        ],
    ];

    public function run(): void
    {
        $teacherSettings = config('sample-exams.teacher');
        $studentSettings = config('sample-exams.student');
        $useEnvironment = filled($teacherSettings['email']);

        $teacherEmail = $teacherSettings['email'];

        if (! $useEnvironment && ! $this->command?->option('no-interaction')) {
            $teacherEmail = $this->command?->ask('Öğretmen e-posta adresi');
        }

        $teacherEmail = Str::lower(trim((string) $teacherEmail));

        if ($teacherEmail === '') {
            throw ValidationException::withMessages([
                'email' => 'Öğretmen e-postasını SSH üzerinden girin veya ortam ayarına SAMPLE_TEACHER_EMAIL ekleyin.',
            ]);
        }

        $teacher = $this->account($teacherEmail, 'Öğretmen', UserRole::Teacher, $useEnvironment ? $teacherSettings : null);

        $studentEmail = $useEnvironment ? $studentSettings['email'] : $this->command?->ask('Öğrenci e-posta adresi (atlamak için boş bırakın)');
        $studentEmail = Str::lower(trim((string) $studentEmail));

        if ($studentEmail === $teacherEmail) {
            throw ValidationException::withMessages(['email' => 'Öğretmen ve öğrenci için farklı e-posta adresleri kullanın.']);
        }

        $student = $studentEmail === '' ? null : $this->account($studentEmail, 'Öğrenci', UserRole::Student, $useEnvironment ? $studentSettings : null);

        Cache::lock('exam-grading:sample-exam-seeder', 30)->block(5, fn () => DB::transaction(function () use ($teacher, $student): void {
            foreach (array_filter([$teacher, $student]) as $account) {
                if (! $account->exists) {
                    $account->save();
                }
            }

            foreach (self::EXAMS as $title => $question) {
                $exam = Exam::query()->firstOrCreate(['teacher_id' => $teacher->id, 'title' => $title]);
                $exam->question()->firstOrCreate([], $question);
            }
        }));

        $this->command?->info('Üç örnek sınav hazır.');
    }

    private function account(string $email, string $label, UserRole $role, ?array $settings): User
    {
        Validator::make(['email' => $email], ['email' => ['required', 'email', 'max:255']])->validate();

        $account = User::query()->firstOrNew(['email' => $email]);

        if ($account->exists) {
            if ($account->role !== $role) {
                throw ValidationException::withMessages(['email' => 'Bu e-posta adresi farklı bir role ait.']);
            }

            return $account;
        }

        if ($settings === null) {
            $settings = [
                'name' => $this->command?->ask($label.' adı'),
                'password' => $this->command?->secret($label.' parolası (en az 8 karakter)', false),
            ];
        }

        $prefix = 'SAMPLE_'.Str::upper($role->value);

        $account->fill(Validator::make([
            'name' => trim((string) $settings['name']),
            'password' => $settings['password'],
        ], [
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', Password::defaults()],
        ], [
            'name.required' => "{$label} adı için {$prefix}_NAME alanını doldurun.",
            'password.required' => "{$label} parolası için {$prefix}_PASSWORD alanını doldurun.",
        ])->validate());

        $account->role = $role;

        return $account;
    }
}

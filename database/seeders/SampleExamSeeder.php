<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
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
        Cache::lock('exam-grading:sample-exam-seeder', 30)
            ->block(5, fn () => DB::transaction(function (): void {
                $accountIds = [];

                foreach (DatabaseSeeder::DEMO_ACCOUNTS as [$name, $email, $password, $role]) {
                    $account = User::query()->firstOrNew(['email' => $email]);

                    if ($account->exists && $account->role !== $role) {
                        throw ValidationException::withMessages(['email' => "{$email} adresi farklı bir role ait."]);
                    }

                    if (! $account->exists) {
                        $account->name = $name;
                        $account->role = $role;
                    }

                    if (! $account->exists || ! Hash::check($password, $account->password)) {
                        $account->password = $password;
                        $account->save();
                    }

                    $accountIds[$email] = $account->id;
                }

                foreach (self::EXAMS as $title => $question) {
                    $exam = Exam::query()->firstOrCreate([
                        'teacher_id' => $accountIds[DatabaseSeeder::DEMO_TEACHER_EMAIL],
                        'title' => $title,
                    ]);
                    $exam->question()->firstOrCreate([], $question);
                }
            }));

        $this->command?->info('Rapordaki demo hesapları ve üç örnek sınav hazır.');
    }
}

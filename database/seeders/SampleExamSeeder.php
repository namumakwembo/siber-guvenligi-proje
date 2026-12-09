<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Exam;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SampleExamSeeder extends Seeder
{
    private const TEACHER_EMAIL = 'ogretmen@sinav.test';

    private const ACCOUNTS = [
        self::TEACHER_EMAIL => ['Deniz Öğretmen', UserRole::Teacher],
        'ogrenci@sinav.test' => ['Ece Öğrenci', UserRole::Student],
    ];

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
        $credentials = Cache::lock('exam-grading:sample-exam-seeder', 30)
            ->block(5, fn () => DB::transaction(function (): array {
                $credentials = [];
                $accountIds = [];

                foreach (self::ACCOUNTS as $email => [$name, $role]) {
                    $account = User::query()->firstOrNew(['email' => $email]);

                    if ($account->exists && $account->role !== $role) {
                        throw ValidationException::withMessages(['email' => "{$email} adresi farklı bir role ait."]);
                    }

                    if (! $account->exists) {
                        $password = Str::password(20, symbols: false);
                        $account->name = $name;
                        $account->role = $role;
                        $account->password = $password;
                        $account->save();

                        $credentials[] = [$email, $password];
                    }

                    $accountIds[$email] = $account->id;
                }

                foreach (self::EXAMS as $title => $question) {
                    $exam = Exam::query()->firstOrCreate([
                        'teacher_id' => $accountIds[self::TEACHER_EMAIL],
                        'title' => $title,
                    ]);
                    $exam->question()->firstOrCreate([], $question);
                }

                return $credentials;
            }));

        if ($credentials !== []) {
            $this->command?->table(['E-posta', 'Parola'], $credentials);
        }

        if (count($credentials) < count(self::ACCOUNTS)) {
            $this->command?->line('Önceden oluşturulan hesaplarda mevcut parolalar geçerlidir.');
        }

        $this->command?->info('Üç örnek sınav hazır.');
    }
}

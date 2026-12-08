<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isLocal()) {
            return;
        }

        $accounts = [
            ['Deniz Öğretmen', 'ogretmen@sinav.test', 'Ogretmen-Demo-2026!', UserRole::Teacher],
            ['Ece Öğrenci', 'ogrenci@sinav.test', 'Ogrenci-Demo-2026!', UserRole::Student],
            ['Arda Öğrenci', 'ogrenci2@sinav.test', 'Ikinci-Ogrenci-Demo-2026!', UserRole::Student],
        ];

        foreach ($accounts as [$name, $email, $password, $role]) {
            $user = User::query()->firstOrNew(['email' => $email]);

            if (! $user->exists) {
                $user->name = $name;
                $user->password = $password;
                $user->role = $role;
                $user->save();
            }
        }
    }
}

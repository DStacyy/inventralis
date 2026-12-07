<?php

namespace Database\Seeders;

use App\Enums\PeranUser;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed demo users for each role.
     */
    public function run(): void
    {
        $pengguna = [
            [
                'name' => 'Dimas',
                'email' => 'dimas@inventralis.test',
                'role' => PeranUser::Admin,
            ],
            [
                'name' => 'Idris',
                'email' => 'idris@inventralis.test',
                'role' => PeranUser::Teknisi,
            ],
            [
                'name' => 'Zuhan',
                'email' => 'zuhan@inventralis.test',
                'role' => PeranUser::Teknisi,
            ],
            [
                'name' => 'Faisal',
                'email' => 'faisal@inventralis.test',
                'role' => PeranUser::Viewer,
            ],
        ];

        foreach ($pengguna as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => 'password123',
                    'role' => $data['role'],
                ]
            );
        }

        User::firstOrCreate(
            ['email' => 'teknisi@lab.test'],
            [
                'name' => 'Teknisi Lab',
                'password' => 'password123',
                'role' => PeranUser::Teknisi,
            ]
        );
    }
}

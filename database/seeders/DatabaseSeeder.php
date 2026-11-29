<?php

namespace Database\Seeders;

use App\Actions\CreateBoard;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->firstOrCreate(
            ['email' => 'demo@example.com'],
            [
                'google_id' => 'demo-google-id',
                'name' => 'Demo',
                'avatar_url' => null,
            ],
        );

        if ($user->boards()->doesntExist()) {
            app(CreateBoard::class)->handle($user, 'Proyek Contoh');
        }
    }
}

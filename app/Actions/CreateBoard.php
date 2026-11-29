<?php

namespace App\Actions;

use App\Enums\StatusRole;
use App\Models\Board;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateBoard
{
    public const MAX_BOARDS = 20;

    /**
     * @var array<int, array{name: string, role: StatusRole|null}>
     */
    private const DEFAULT_STATUSES = [
        ['name' => 'Pending', 'role' => StatusRole::Intake],
        ['name' => 'Progress', 'role' => null],
        ['name' => 'Selesai', 'role' => StatusRole::Done],
    ];

    public function handle(User $user, string $name): Board
    {
        return DB::transaction(function () use ($user, $name): Board {
            User::query()->whereKey($user->getKey())->lockForUpdate()->first();

            $boardCount = $user->boards()->count();

            if ($boardCount >= self::MAX_BOARDS) {
                throw ValidationException::withMessages([
                    'name' => 'Batas '.self::MAX_BOARDS.' board per akun sudah tercapai.',
                ]);
            }

            $board = $user->boards()->create([
                'name' => $name,
                'position' => ((int) $user->boards()->max('position')) + 1,
            ]);

            foreach (self::DEFAULT_STATUSES as $position => $status) {
                $board->statuses()->create([
                    'name' => $status['name'],
                    'position' => $position,
                    'role' => $status['role'],
                    'is_system' => true,
                ]);
            }

            return $board;
        });
    }
}

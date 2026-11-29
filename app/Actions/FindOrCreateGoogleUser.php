<?php

namespace App\Actions;

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;

class FindOrCreateGoogleUser
{
    public function handle(string $googleId, string $name, string $email, ?string $avatarUrl): User
    {
        $email = mb_strtolower(trim($email));

        $user = User::query()->where('google_id', $googleId)->first()
            ?? User::query()->where('email', $email)->first();

        if ($user instanceof User) {
            return $this->updateFromGoogle($user, $googleId, $name, $email, $avatarUrl);
        }

        try {
            return User::query()->create([
                'google_id' => $googleId,
                'name' => $name,
                'email' => $email,
                'avatar_url' => $avatarUrl,
            ]);
        } catch (UniqueConstraintViolationException) {
            $user = User::query()->where('google_id', $googleId)->firstOrFail();

            return $this->updateFromGoogle($user, $googleId, $name, $email, $avatarUrl);
        }
    }

    private function updateFromGoogle(
        User $user,
        string $googleId,
        string $name,
        string $email,
        ?string $avatarUrl,
    ): User {
        $attributes = [
            'google_id' => $googleId,
            'name' => $name,
            'avatar_url' => $avatarUrl,
        ];

        $emailIsTaken = User::query()
            ->where('email', $email)
            ->whereKeyNot($user->getKey())
            ->exists();

        if (! $emailIsTaken) {
            $attributes['email'] = $email;
        }

        $user->update($attributes);

        return $user;
    }
}

<?php

namespace Tests\Feature;

use App\Actions\FindOrCreateGoogleUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_google(): void
    {
        Socialite::fake('google');

        $this->get(route('auth.google.redirect'))
            ->assertRedirect('https://socialite.fake/google/authorize');
    }

    public function test_callback_creates_the_user_and_logs_them_in(): void
    {
        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-1',
            'name' => 'Dian',
            'email' => 'dian@example.com',
            'avatar' => 'https://example.com/avatar.jpg',
        ]));

        $this->get(route('auth.google.callback'))
            ->assertRedirect(route('boards.index'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'google_id' => 'google-1',
            'name' => 'Dian',
            'email' => 'dian@example.com',
            'avatar_url' => 'https://example.com/avatar.jpg',
        ]);
    }

    public function test_callback_without_email_is_rejected(): void
    {
        Socialite::fake('google', SocialiteUser::fake([
            'email' => '',
        ]));

        $this->get(route('auth.google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');

        $this->assertGuest();
        $this->assertSame(0, User::query()->count());
    }

    public function test_repeated_login_does_not_duplicate_the_user(): void
    {
        $action = app(FindOrCreateGoogleUser::class);

        $first = $action->handle('google-1', 'Dian', 'dian@example.com', null);
        $second = $action->handle('google-1', 'Dian Baru', 'dian@example.com', null);

        $this->assertTrue($first->is($second));
        $this->assertSame(1, User::query()->count());
        $this->assertSame('Dian Baru', $second->name);
    }

    public function test_existing_email_is_linked_to_google_once(): void
    {
        $existing = User::factory()->create([
            'google_id' => null,
            'email' => 'dian@example.com',
        ]);

        $user = app(FindOrCreateGoogleUser::class)
            ->handle('google-1', 'Dian', 'dian@example.com', null);

        $this->assertTrue($existing->is($user));
        $this->assertSame('google-1', $user->google_id);
        $this->assertSame(1, User::query()->count());
    }

    public function test_changed_google_email_updates_the_same_user(): void
    {
        $this->actingAs(User::factory()->create([
            'google_id' => 'google-1',
            'email' => 'lama@example.com',
        ]));

        $user = app(FindOrCreateGoogleUser::class)
            ->handle('google-1', 'Dian', 'baru@example.com', null);

        $this->assertSame('baru@example.com', $user->email);
        $this->assertSame(1, User::query()->count());
    }

    public function test_changed_google_email_never_takes_over_another_account(): void
    {
        User::factory()->create([
            'google_id' => 'google-2',
            'email' => 'dipakai@example.com',
        ]);

        $user = User::factory()->create([
            'google_id' => 'google-1',
            'email' => 'lama@example.com',
        ]);

        $updated = app(FindOrCreateGoogleUser::class)
            ->handle('google-1', 'Dian', 'dipakai@example.com', null);

        $this->assertTrue($user->is($updated));
        $this->assertSame('lama@example.com', $updated->email);
    }

    public function test_authenticated_user_can_log_out(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }
}

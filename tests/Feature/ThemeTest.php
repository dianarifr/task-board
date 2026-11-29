<?php

namespace Tests\Feature;

use App\Enums\Theme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThemeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_the_login_page(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Lanjut dengan Google');
    }

    public function test_authenticated_user_is_redirected_to_boards(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertRedirect(route('boards.index'));
    }

    public function test_user_can_save_a_theme_preference(): void
    {
        $user = User::factory()->create(['theme' => Theme::System]);

        $this->actingAs($user)
            ->putJson(route('theme.update'), ['theme' => 'dark'])
            ->assertNoContent();

        $this->assertSame(Theme::Dark, $user->fresh()->theme);
    }

    public function test_unknown_theme_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->putJson(route('theme.update'), ['theme' => 'neon'])
            ->assertUnprocessable();

        $this->assertSame(Theme::System, $user->fresh()->theme);
    }

    public function test_guest_cannot_save_a_theme(): void
    {
        $this->putJson(route('theme.update'), ['theme' => 'dark'])
            ->assertUnauthorized();
    }

    public function test_saved_theme_is_rendered_on_the_layout(): void
    {
        $user = User::factory()->create(['theme' => Theme::Dark]);

        $this->actingAs($user)
            ->get(route('boards.index'))
            ->assertOk()
            ->assertSee('data-theme-preference="dark"', false);
    }
}

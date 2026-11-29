<?php

namespace Tests\Feature;

use App\Actions\CreateBoard;
use App\Enums\StatusRole;
use App\Models\Board;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BoardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_the_board_list(): void
    {
        $this->get(route('boards.index'))
            ->assertRedirect(route('login'));
    }

    public function test_user_only_sees_their_own_boards(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $own = Board::factory()->for($user)->create(['name' => 'Board Sendiri']);
        Board::factory()->for($other)->create(['name' => 'Board Orang']);

        $this->actingAs($user)
            ->get(route('boards.index'))
            ->assertOk()
            ->assertSee($own->name)
            ->assertDontSee('Board Orang');
    }

    public function test_creating_a_board_adds_the_three_default_statuses(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('boards.store'), ['name' => 'Proyek Situs']);

        $board = Board::query()->sole();

        $response->assertRedirect(route('boards.show', $board));

        $this->assertSame($user->getKey(), $board->user_id);
        $this->assertSame(
            ['Pending', 'Progress', 'Selesai'],
            $board->statuses()->orderBy('position')->pluck('name')->all(),
        );
        $this->assertSame(StatusRole::Intake, $board->statuses()->where('name', 'Pending')->sole()->role);
        $this->assertSame(StatusRole::Done, $board->statuses()->where('name', 'Selesai')->sole()->role);
        $this->assertSame(3, $board->statuses()->where('is_system', true)->count());
    }

    public function test_board_name_is_required(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('boards.store'), ['name' => ''])
            ->assertSessionHasErrors('name');

        $this->assertSame(0, Board::query()->count());
    }

    public function test_a_user_cannot_create_more_than_twenty_boards(): void
    {
        $user = User::factory()->create();
        Board::factory()->count(CreateBoard::MAX_BOARDS)->for($user)->create();

        $this->actingAs($user)
            ->post(route('boards.store'), ['name' => 'Board ke dua puluh satu'])
            ->assertSessionHasErrors('name');

        $this->assertSame(CreateBoard::MAX_BOARDS, $user->boards()->count());
    }

    public function test_another_users_board_is_not_found(): void
    {
        $user = User::factory()->create();
        $board = Board::factory()->for(User::factory())->create();

        $this->actingAs($user)
            ->get(route('boards.show', $board))
            ->assertNotFound();
    }

    public function test_board_page_shows_its_columns(): void
    {
        $user = User::factory()->create();
        $board = app(CreateBoard::class)->handle($user, 'Proyek Situs');

        $this->actingAs($user)
            ->get(route('boards.show', $board))
            ->assertOk()
            ->assertSee('Proyek Situs')
            ->assertSee('Pending')
            ->assertSee('Progress')
            ->assertSee('Selesai')
            ->assertSee('Belum ada task');
    }
}

<?php

namespace App\Http\Controllers;

use App\Actions\CreateBoard;
use App\Models\Board;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BoardController extends Controller
{
    public function index(Request $request): View
    {
        $boards = $request->user()
            ->boards()
            ->withCount(['tasks' => fn (Builder $query) => $query->active()])
            ->get();

        return view('boards.index', [
            'boards' => $boards,
        ]);
    }

    public function store(Request $request, CreateBoard $createBoard): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60'],
        ]);

        $board = $createBoard->handle($request->user(), $validated['name']);

        return redirect()
            ->route('boards.show', $board)
            ->with('status', 'Board dibuat.');
    }

    public function show(Request $request, Board $board): View
    {
        $board = $request->user()
            ->boards()
            ->with(['statuses' => fn ($query) => $query
                ->with(['tasks' => fn ($tasks) => $tasks->active()->orderBy('position')])
                ->orderBy('position')])
            ->findOrFail($board->getKey());

        return view('boards.show', [
            'board' => $board,
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use Illuminate\View\View;

class TournamentController extends Controller
{
    /**
     * Show the tournaments that can be managed.
     */
    public function index(): View
    {
        $tournaments = Tournament::query()
            ->with(['dates.timeSlots', 'categories'])
            ->withCount('categories')
            ->orderByDesc('tournament_year')
            ->orderBy('name')
            ->get();

        return view('admin.tournaments.index', [
            'tournaments' => $tournaments,
        ]);
    }
}

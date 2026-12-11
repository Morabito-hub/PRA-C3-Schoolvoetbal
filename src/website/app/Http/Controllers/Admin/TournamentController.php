<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use Illuminate\Http\Request;

class TournamentController extends Controller
{
    public function index()
    {
        $tournaments = Tournament::with([
            'dates.timeSlots',
            'categories',
        ])->orderBy('tournament_year', 'desc')->get();

        return view('admin.tournaments.index', compact('tournaments'));
    }
}
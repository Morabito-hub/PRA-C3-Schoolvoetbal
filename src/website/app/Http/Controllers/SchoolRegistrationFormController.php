<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use Illuminate\Contracts\View\View;

class SchoolRegistrationFormController extends Controller
{
    public function create(): View
    {
        $tournaments = Tournament::with([
            'dates.timeSlots',
            'categories',
        ])
            ->orderBy('tournament_year', 'desc')
            ->get();

        return view('inschrijven', compact('tournaments'));
    }
}

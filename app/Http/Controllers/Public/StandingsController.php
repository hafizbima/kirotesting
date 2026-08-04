<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Admin\StandingsController as AdminStandingsController;
use App\Http\Controllers\Controller;
use App\Models\Tournament;
use Illuminate\View\View;

class StandingsController extends Controller
{
    public function index(Tournament $tournament): View
    {
        $standings = AdminStandingsController::calculateStandings($tournament);

        return view('public.standings.index', compact('tournament', 'standings'));
    }
}

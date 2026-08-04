<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use Illuminate\View\View;

class StandingsController extends Controller
{
    public function index(Tournament $tournament): View
    {
        $standings = $this->calculateStandings($tournament);

        return view('admin.standings.index', compact('tournament', 'standings'));
    }

    public static function calculateStandings(Tournament $tournament): array
    {
        $participants = $tournament->participants()->get();

        $finishedMatches = $tournament->matches()
            ->where('status', 'finished')
            ->with(['participantA', 'participantB'])
            ->get();

        $stats = [];

        foreach ($participants as $participant) {
            $stats[$participant->id] = [
                'participant'      => $participant,
                'played'           => 0,
                'wins'             => 0,
                'losses'           => 0,
                'draws'            => 0,
                'total_points'     => 0,
                'points_scored'    => 0,
                'points_conceded'  => 0,
                'point_diff'       => 0,
            ];
        }

        foreach ($finishedMatches as $match) {
            $idA = $match->participant_a_id;
            $idB = $match->participant_b_id;

            if (!isset($stats[$idA]) || !isset($stats[$idB])) {
                continue;
            }

            $scoreA = $match->score_a ?? 0;
            $scoreB = $match->score_b ?? 0;
            $pointAwarded = $match->point_awarded ?? 0;

            // Played count
            $stats[$idA]['played']++;
            $stats[$idB]['played']++;

            // Scores
            $stats[$idA]['points_scored']   += $scoreA;
            $stats[$idA]['points_conceded'] += $scoreB;
            $stats[$idB]['points_scored']   += $scoreB;
            $stats[$idB]['points_conceded'] += $scoreA;

            // Win/Loss/Draw
            if ($match->winner_id === null) {
                // Draw
                $stats[$idA]['draws']++;
                $stats[$idB]['draws']++;
                $stats[$idA]['total_points'] += 1;
                $stats[$idB]['total_points'] += 1;
            } elseif ($match->winner_id === $idA) {
                $stats[$idA]['wins']++;
                $stats[$idB]['losses']++;
                $stats[$idA]['total_points'] += $pointAwarded;
                $stats[$idB]['total_points'] += 0;
            } else {
                $stats[$idB]['wins']++;
                $stats[$idA]['losses']++;
                $stats[$idB]['total_points'] += $pointAwarded;
                $stats[$idA]['total_points'] += 0;
            }
        }

        // Calculate point diff
        foreach ($stats as &$row) {
            $row['point_diff'] = $row['points_scored'] - $row['points_conceded'];
        }
        unset($row);

        // Sort: total_points DESC, point_diff DESC, wins DESC
        usort($stats, function ($a, $b) {
            if ($b['total_points'] !== $a['total_points']) {
                return $b['total_points'] <=> $a['total_points'];
            }
            if ($b['point_diff'] !== $a['point_diff']) {
                return $b['point_diff'] <=> $a['point_diff'];
            }
            return $b['wins'] <=> $a['wins'];
        });

        return $stats;
    }
}

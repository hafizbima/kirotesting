<?php

namespace Tests\Unit;

use App\Models\TournamentMatch;
use PHPUnit\Framework\TestCase;

class TournamentMatchTest extends TestCase
{
    public function test_calculate_points_returns_winner_a_on_high_margin(): void
    {
        $match = new TournamentMatch([
            'participant_a_id' => 1,
            'participant_b_id' => 2,
        ]);

        $result = $match->calculatePoints(40, 30);

        $this->assertEquals(1, $result['winner_id']);
        $this->assertEquals(3, $result['point_awarded']);
    }

    public function test_calculate_points_returns_winner_b_on_low_margin(): void
    {
        $match = new TournamentMatch([
            'participant_a_id' => 1,
            'participant_b_id' => 2,
        ]);

        $result = $match->calculatePoints(38, 40);

        $this->assertEquals(2, $result['winner_id']);
        $this->assertEquals(2, $result['point_awarded']);
    }

    public function test_calculate_points_returns_draw_on_equal_scores(): void
    {
        $match = new TournamentMatch([
            'participant_a_id' => 1,
            'participant_b_id' => 2,
        ]);

        $result = $match->calculatePoints(20, 20);

        $this->assertNull($result['winner_id']);
        $this->assertEquals(1, $result['point_awarded']);
    }
}

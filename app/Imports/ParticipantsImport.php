<?php

namespace App\Imports;

use App\Models\Participant;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class ParticipantsImport implements ToModel, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;

    protected int $tournamentId;

    public function __construct(int $tournamentId)
    {
        $this->tournamentId = $tournamentId;
    }

    public function model(array $row): ?Participant
    {
        // Support "name" or "nama" as column header
        $name = $row['name'] ?? $row['nama'] ?? null;

        if (empty($name)) {
            return null;
        }

        return new Participant([
            'tournament_id' => $this->tournamentId,
            'name'          => trim($name),
        ]);
    }
}

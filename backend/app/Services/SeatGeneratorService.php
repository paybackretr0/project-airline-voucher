<?php

namespace App\Services;

class SeatGeneratorService
{
    private const SEAT_MAPS = [
        'ATR' => ['rows' => [1, 18], 'cols' => ['A', 'C', 'D', 'F']],
        'Airbus 320' => ['rows' => [1, 32], 'cols' => ['A', 'B', 'C', 'D', 'E', 'F']],
        'Boeing 737 Max' => ['rows' => [1, 32], 'cols' => ['A', 'B', 'C', 'D', 'E', 'F']],
    ];

    public function generate(string $aircraftType): array
    {
        $map = self::SEAT_MAPS[$aircraftType] ?? throw new \InvalidArgumentException("Unknown aircraft type: {$aircraftType}");

        $seats = [];
        for ($row = $map['rows'][0]; $row <= $map['rows'][1]; $row++) {
            foreach ($map['cols'] as $col) {
                $seats[] = "{$row}{$col}";
            }
        }

        shuffle($seats);

        return array_slice($seats, 0, 3);
    }
}

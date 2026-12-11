<?php

/** Display rules for a particular league and season; match results stay intact. */
function league_table_rules(int $seasonId, int $leagueId): array
{
    $rules = [
        'promotion_places' => $leagueId === 1 ? 3 : 2,
        'relegation_places' => $leagueId === 1 ? 4 : 2,
        'withdrawn_player_ids' => [],
    ];

    // Podzim 2026, Podzimek a Synové 2. liga sk. A: Marek Pecina odstoupil.
    // Explicit season/league/player IDs keep the exception out of other seasons.
    if ($seasonId === 6 && $leagueId === 2) {
        $rules['withdrawn_player_ids'] = [142];
        $rules['relegation_places'] = 1;
    }

    return $rules;
}

/** Move withdrawn players below the standings, preserving all scores and ties. */
function league_table_order_withdrawals(array $rows, array $withdrawnPlayerIds): array
{
    $active = [];
    $withdrawn = [];
    foreach ($rows as $row) {
        $row['withdrawn'] = in_array((int)$row['player_id'], $withdrawnPlayerIds, true);
        if ($row['withdrawn']) {
            $withdrawn[] = $row;
        } else {
            $active[] = $row;
        }
    }

    return array_merge($active, $withdrawn);
}

<?php

return [
    'currency' => 'UGX',
    'rooms' => [
        'single' => [
            'label' => 'Single',
            'capacity' => 1,
            'inventory' => 10,
            'base_price' => 200000, // TODO: DB: replace mock inventory and base price with live room data.
            'full_board_extra' => ['min' => 50000, 'max' => 50000], // TODO: DB: confirm the single full-board add-on.
        ],
        'double' => [
            'label' => 'Double',
            'capacity' => 2,
            'inventory' => 10,
            'base_price' => 200000, // TODO: DB: replace mock inventory and base price with live room data.
            'full_board_extra' => ['min' => 300000, 'max' => 350000], // TODO: DB: confirm the double full-board add-on.
        ],
    ],
    'boards' => [
        'room_only' => [
            'label' => 'Room only',
            'meals' => 'No meals included',
            'extra' => ['min' => 0, 'max' => 0],
        ],
        'half_board' => [
            'label' => 'Half board',
            'meals' => 'Breakfast and dinner',
            'extra' => ['min' => 50000, 'max' => 50000], // TODO: DB: confirm half-board pricing and inclusions.
        ],
        'full_board' => [
            'label' => 'Full board',
            'meals' => 'Breakfast, lunch and dinner',
        ],
    ],
];

<?php

/*
 * Edit this file to change categories, slider limits or
 * how the surplus is divided. Names are in the lang folder (budget.php).
 */
return [
    'default_net_pay' => 9000,

    'groups' => [
        'housing' => [
            'color' => '#2f7cf6',
            'items' => [
                'rent' => ['default' => 2200, 'max' => 6000],
                'utilities' => ['default' => 1500, 'max' => 4000],
            ],
        ],
        'food' => [
            'color' => '#1a9d5a',
            'items' => [
                'staples' => ['default' => 3000, 'max' => 6000],
                'delivery' => ['default' => 0, 'max' => 3000],
            ],
        ],
        'family' => [
            'color' => '#f4b400',
            'items' => [
                'daughter' => ['default' => 1200, 'max' => 4000],
                'transit' => ['default' => 720, 'max' => 2500],
            ],
        ],
    ],

    /*
     * Surplus weights. With a ₱380 surplus these give exactly ₱250 / ₱80 / ₱50,
     * and they scale in the same proportion for any other surplus.
     */
    'surplus_weights' => [
        'savings' => 250,
        'investment' => 80,
        'retirement' => 50,
    ],

    'buckets' => [
        'spending' => ['color' => '#2f7cf6'],
        'savings' => ['color' => '#4fd06d'],
        'investment' => ['color' => '#ffd60a'],
        'retirement' => ['color' => '#ff7f7f'],
    ],
];

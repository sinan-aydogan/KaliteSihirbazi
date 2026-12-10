<?php

/*
 * FMEA action priority (AP) table in the layout of the AIAG & VDA FMEA
 * Handbook (2019): severity band => occurrence band => [D 7-10, D 5-6,
 * D 2-4, D 1]. NOTE: entered from the handbook's layout, not yet checked
 * cell by cell against a licensed copy; correct it here if a cell differs.
 * RPN (S × O × D) is computed as well.
 */
return [
    'action_priority' => [
        // severity 9-10
        9 => [8 => ['H', 'H', 'H', 'H'], 6 => ['H', 'H', 'H', 'H'], 4 => ['H', 'H', 'H', 'M'], 2 => ['H', 'M', 'L', 'L'], 1 => ['L', 'L', 'L', 'L']],
        // severity 7-8
        7 => [8 => ['H', 'H', 'H', 'H'], 6 => ['H', 'H', 'H', 'M'], 4 => ['H', 'M', 'M', 'M'], 2 => ['M', 'M', 'L', 'L'], 1 => ['L', 'L', 'L', 'L']],
        // severity 4-6
        4 => [8 => ['H', 'H', 'M', 'M'], 6 => ['M', 'M', 'M', 'L'], 4 => ['M', 'L', 'L', 'L'], 2 => ['L', 'L', 'L', 'L'], 1 => ['L', 'L', 'L', 'L']],
        // severity 2-3
        2 => [8 => ['M', 'M', 'L', 'L'], 6 => ['L', 'L', 'L', 'L'], 4 => ['L', 'L', 'L', 'L'], 2 => ['L', 'L', 'L', 'L'], 1 => ['L', 'L', 'L', 'L']],
        // severity 1
        1 => [8 => ['L', 'L', 'L', 'L'], 6 => ['L', 'L', 'L', 'L'], 4 => ['L', 'L', 'L', 'L'], 2 => ['L', 'L', 'L', 'L'], 1 => ['L', 'L', 'L', 'L']],
    ],
];

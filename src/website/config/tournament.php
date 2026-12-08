<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Fields
    |--------------------------------------------------------------------------
    |
    | The fields that matches can be scheduled on. The generator uses these
    | names for the `field_name` column on the matches table.
    |
    */
    'fields' => ['Veld 1', 'Veld 2', 'Veld 3', 'Veld 4'],

    /*
    |--------------------------------------------------------------------------
    | Match duration
    |--------------------------------------------------------------------------
    |
    | The length of a single match in minutes. Time slots are generated with
    | this interval between the start and end of the tournament day.
    |
    */
    'match_duration_minutes' => 30,

    /*
    |--------------------------------------------------------------------------
    | Tournament day
    |--------------------------------------------------------------------------
    |
    | The first and last time a match can start on a tournament date.
    |
    */
    'day_start_time' => '09:00',
    'day_end_time' => '17:00',
];

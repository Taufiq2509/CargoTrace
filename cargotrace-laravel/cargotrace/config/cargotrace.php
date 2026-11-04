<?php

return [
    /*
    |--------------------------------------------------------------------
    | Project scenario parameters (UAS Individual Final Project).
    |--------------------------------------------------------------------
    */
    'project_type' => 'individual',


    // Hours after which a delay is considered the group's "full" threshold.
    // Severity bands below are derived from this single number so changing
    // it (per the brief: "threshold must be configurable") rescales both.
    'delay_threshold_hours' => env('CARGOTRACE_DELAY_THRESHOLD_HOURS', 12),

    'primary_exception_type' => env('CARGOTRACE_PRIMARY_EXCEPTION', 'CUSTOMS_HOLD'),

    'route_scope' => 'Global (Worldwide Multi-Modal Network)',

    'kpi' => 'on_time_delivery_rate',
];


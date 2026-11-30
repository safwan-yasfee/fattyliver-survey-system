<?php

return [
    'organization' => 'Fatty Liver Research & Management System',

    'score_labels' => [
        'fib4' => 'FIB-4',
        'apri' => 'APRI',
        'nfs' => 'NFS',
    ],

    /*
     * Configure institution-approved interpretation rules only.
     *
     * Required keys for an enabled rule:
     * low_below, high_above, gauge_min, gauge_max.
     *
     * Optional:
     * min_age, max_age.
     *
     * Until configured, numeric scores display "Unclassified".
     */
    'scores' => [
        'fib4' => null,
        'apri' => null,
        'nfs' => null,
    ],
];
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Attendance session-creation gate
    |--------------------------------------------------------------------------
    |
    | Mirrors legacy jur/presensi.edit.php: a lecturer can only open a new
    | attendance session (the first one of the day for a given class) from
    | the campus network, and only within a window around the class's
    | scheduled start time. Legacy hardcoded the allowed IP prefixes in
    | PHP; here they're configurable via .env so campus IT can adjust them
    | without a code change.
    |
    | ip_prefixes: match against the start of the client's IP address
    | (same semantics as legacy's substr($_SERVER['REMOTE_ADDR'],0,3) check
    | — a literal string-prefix match, not real CIDR/subnet math).
    |
    | window_before_minutes / window_after_minutes: how early/late a session
    | can be opened relative to the class's JamMulai (legacy: 11 before,
    | 21 after).
    */

    'ip_prefixes' => array_filter(explode(',', (string) env('PRESENSI_ALLOWED_IP_PREFIXES', '172,36.,10.,192'))),

    'window_before_minutes' => (int) env('PRESENSI_WINDOW_BEFORE_MINUTES', 11),

    'window_after_minutes' => (int) env('PRESENSI_WINDOW_AFTER_MINUTES', 21),

];

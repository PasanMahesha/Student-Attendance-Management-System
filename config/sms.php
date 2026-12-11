<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Calendar
    |--------------------------------------------------------------------------
    |
    | Number of months (including the current one) shown in each student's
    | attendance / payment calendar.
    |
    */

    'calendar_months' => (int) env('CALENDAR_MONTHS', 3),

    /*
    |--------------------------------------------------------------------------
    | Record retention
    |--------------------------------------------------------------------------
    |
    | Attendance and payment records older than this many months (including
    | the current one) are deleted nightly by `sms:prune-records`.
    | Set to 0 to keep every record forever.
    |
    */

    'retention_months' => (int) env('RECORD_RETENTION_MONTHS', 3),

    /*
    |--------------------------------------------------------------------------
    | Initial super admin
    |--------------------------------------------------------------------------
    |
    | Used by the database seeder to create the first super admin account.
    |
    */

    'super_admin' => [
        'name' => env('SUPER_ADMIN_NAME', 'Super Admin'),
        'email' => env('SUPER_ADMIN_EMAIL', 'superadmin@example.com'),
        'password' => env('SUPER_ADMIN_PASSWORD', 'ChangeMe123!'),
    ],

];

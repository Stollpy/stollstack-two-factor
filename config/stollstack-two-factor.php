<?php

declare(strict_types=1);

return [

    'confirm' => true,

    'confirm_password' => true,

    'exempt_routes' => [
        'profile',
        'logout',
        'two-factor.*',
        'password.*',
        'verification.*',
    ],

    'redirect_route' => 'profile.show',

    'warning_message' => 'Please enable two-factor authentication to continue.',

];

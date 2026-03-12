<?php

declare(strict_types=1);

return [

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

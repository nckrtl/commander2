<?php

return [
    'except' => ['horizon.*'],
    'groups' => [
        'unauthenticated' => ['login', 'two-factor.login', 'password.request', 'password.email', 'password.update'],
    ],
];

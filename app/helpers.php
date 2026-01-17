<?php

use App\Models\User;
use Inertia\Inertia;

if (! function_exists('user')) {
    function user(): ?User
    {
        return request()->user() ?? auth()->user();
    }
}

if (! function_exists('inertia')) {
    function inertia(...$args): \Inertia\Response
    {
        return Inertia::render(...$args);
    }
}

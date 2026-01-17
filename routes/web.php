<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return inertia('Public/Home', ['pageTitle' => 'Homeo']);
});

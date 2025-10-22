<?php

use App\Http\Controllers\TestPageController;
use Illuminate\Support\Facades\Route;

Route::get('/test-api', [TestPageController::class, 'show']);

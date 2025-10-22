<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\TopCompaniesController;

Route::get('/health', function () {
    return response()->json(['ok' => true]);
});

Route::get('/test', function () {
    return response()->json([
        'message' => 'API is working!',
        'timestamp' => now()
    ]);
});

Route::get('companies/top-rated', [TopCompaniesController::class, 'getTopRatedCompanies']);

Route::apiResource('users', UserController::class);
Route::apiResource('companies', CompanyController::class);
Route::apiResource('comments', CommentController::class);

Route::prefix('companies')->group(function () {
    Route::get('{company}/comments', [CompanyController::class, 'getCompanyComments']);
    Route::get('{company}/rating', [CompanyController::class, 'getCompanyRating']);
});

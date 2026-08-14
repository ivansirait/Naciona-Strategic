<?php

use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\PortfolioController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\SiteSettingController;
use App\Http\Controllers\Api\StatController;
use App\Http\Controllers\Api\TestimonialController;
use App\Http\Controllers\Api\UploadController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::apiResource('services', ServiceController::class);
Route::apiResource('portfolios', PortfolioController::class);
Route::apiResource('testimonials', TestimonialController::class);
Route::apiResource('blogs', BlogController::class);
Route::apiResource('stats', StatController::class);
Route::apiResource('contacts', ContactController::class);
Route::apiResource('users', UserController::class);
Route::get('site-settings', [SiteSettingController::class, 'index']);
Route::put('site-settings', [SiteSettingController::class, 'update']);
Route::post('upload', [UploadController::class, 'store']);

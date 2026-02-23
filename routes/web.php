<?php

use App\Http\Controllers\VSLController;
use App\Http\Controllers\SampleLandingController;
use Illuminate\Support\Facades\Route;

Route::post('api/quiz/submit', [VSLController::class, 'submitQuiz']);
Route::post('api/vsl/initial-data', [VSLController::class, 'getInitialData']);
Route::post('api/vsl/screen-audio', [VSLController::class, 'getScreenAudio']);

Route::get('/vsl/player', [VSLController::class, 'showPlayer'])->name('vsl.player');
Route::get('/{design_id}/{country}', [SampleLandingController::class, 'asyncLandingpageView'])
    ->where('design_id', '231922')
    ->name('landingpage.view');

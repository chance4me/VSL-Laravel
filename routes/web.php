<?php

use App\Http\Controllers\SampleLandingController;
use Illuminate\Support\Facades\Route;

Route::get('/{design_id}/{country}', [SampleLandingController::class, 'asyncLandingpageView'])
    ->where('design_id', '231922')
    ->name('landingpage.view');

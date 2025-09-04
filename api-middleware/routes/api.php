<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleAPIGeeController;
use App\Http\Controllers\LandOwnerDetailsController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('/OTAPI/{vendor}/{cbs}', [GoogleAPIGeeController::class, 'GoogleApiGee'])->name('OTAPI');
Route::post('/get-land-owner', [LandOwnerDetailsController::class, 'getOwnerDetails']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

<?php

use App\Http\Controllers\Api\EventController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResources('events', EventController::class);
Route::apiResources('events.attendees', AttendeeController::class)->scoped(['attendee' => 'event']);     


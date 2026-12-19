<?php

use App\Http\Controllers\SupportTicketController;
use Illuminate\Support\Facades\Route;

Route::pattern('ticket', '[0-9]+');
Route::apiResource('tickets', SupportTicketController::class);

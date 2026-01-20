<?php

use App\Http\Controllers\EmailSendController;
use Illuminate\Support\Facades\Route;

Route::post('v1/email/send', EmailSendController::class);
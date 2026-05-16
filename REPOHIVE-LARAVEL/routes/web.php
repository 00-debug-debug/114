<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SmsController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\GoogleController;

Route::get('/', function () {
    return view('partials.index');
})->name('index');

Route::get('/mailbox', function () {
    return view('partials.mailbox');
})->name('mailbox');

Route::get('/otp-phone', function () {
    return view('otp.otp-phone');
})->name('otp.otp-phone');

Route::post('/otp-phone', [SmsController::class, 'sendSms'])
    ->name('otp.phone.send');

Route::post('/otp-email', [EmailController::class, 'sendEmail'])
    ->name('otp.email.send');

Route::get('/otp-email', function () {
    return view('otp.otp-email');
})->name('otp.otp-email');

Route::get('/validate-otp', function () {
    return view('otp.validate-otp');
})->name('otp.validate-otp');

Route::post('/validate-otp', [OtpController::class, 'validate'])
    ->name('otp.validate.submit');


Route::get('/google-login', function () {
    return view('auth.google-login');
})->name('google-login');

Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');


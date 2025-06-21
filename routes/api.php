<?php

use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\Flight\FlightController;
use App\Http\Controllers\Api\GoolgleCalenderController;
use App\Http\Controllers\Api\Signature\SignatureController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SocialAuthController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\GeneralDeclaration\GeneralDeclarationController;
use App\Http\Controllers\Api\GoogleCalenderController;
use App\Http\Controllers\Api\People\PeopleController;
use App\Http\Controllers\Api\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


//Social Login
Route::post('/social-login', [SocialAuthController::class, 'socialLogin']);

//Register API
Route::controller(RegisterController::class)->prefix('users/register')->group(function () {
    // User Register
    Route::post('/', 'userRegister');

    // Verify OTP
    Route::post('/otp-verify', 'otpVerify');

    // Resend OTP
    Route::post('/otp-resend', 'otpResend');
});

//Login API
Route::controller(LoginController::class)->prefix('users/login')->group(function () {

    // User Login
    Route::post('/', 'userLogin');

    // Verify Email
    Route::post('/email-verify', 'emailVerify');

    // Resend OTP
    Route::post('/otp-resend', 'otpResend');

    // Verify OTP
    Route::post('/otp-verify', 'otpVerify');

    //Reset Password
    Route::post('/reset-password', 'resetPassword');
});

Route::group(['middleware' => ['jwt.verify']], function() {

    Route::controller(UserController::class)->prefix('users')->group(function () {
        Route::get('/data', 'userData');
        Route::post('/data/update', 'userUpdate');
        Route::post('/logout', 'logoutUser');
        Route::delete('/delete', 'deleteUser');
        Route::post('/password/change','changePassword');
    });


    Route::controller(SignatureController::class)->group(function(){
        Route::post('/signature','store');
        Route::get('/signature','index');
    });

    Route::controller(FlightController::class)->group(function(){
        Route::post('/flight','store');
    });

    Route::controller(PeopleController::class)->group(function(){
        Route::post('/people','store');
        Route::get('/crews','getCrews');
        Route::get('/people','index');
        Route::post('/people_delete/{id}','destroy');
    });

    Route::controller(DashboardController::class)->group(function(){
        Route::get('/dashboard','index');
    });

    Route::post('/gen_dec_delete/{id}',[GeneralDeclarationController::class,'destroy']);

    Route::controller(GoogleCalenderController::class)->group(function () {
       Route::get('/google/redirect', 'redirectToGoogle');
        Route::get('/google/callback',  'handleGoogleCallback');
    });

});

<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\Staff\EventManagementController;
use App\Http\Controllers\StaffLoginController;
use App\Http\Middleware\StaffMiddleware;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [EventController::class, 'index'])->name('home');
Route::get('/pasakumi/{event}', [EventController::class, 'show'])->name('events.show');

Route::post('/pasakumi/{event}/atsauksmes', [FeedbackController::class, 'store'])->name('feedback.store');

// Staff authentication
Route::get('/login', [StaffLoginController::class, 'create'])->name('login');
Route::post('/login', [StaffLoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
Route::post('/logout', [StaffLoginController::class, 'destroy'])->middleware('auth')->name('logout');

// Staff event and feedback management
Route::middleware(['auth', StaffMiddleware::class])->group(function () {
    Route::get('/parvaldiba/pasakumi', [EventManagementController::class, 'index'])->name('staff.index');
    Route::get('/parvaldiba/pasakumi/jauns', [EventManagementController::class, 'create'])->name('staff.create');
    Route::post('/parvaldiba/pasakumi', [EventManagementController::class, 'store'])->name('staff.store');
    Route::get('/parvaldiba/pasakumi/{event}/rediget', [EventManagementController::class, 'edit'])->name('staff.edit');
    Route::patch('/parvaldiba/pasakumi/{event}', [EventManagementController::class, 'update'])->name('staff.update');
    Route::delete('/parvaldiba/pasakumi/{event}', [EventManagementController::class, 'destroy'])->name('staff.destroy');

    Route::get('/parvaldiba/pasakumi/{event}/atsauksmes', [EventManagementController::class, 'feedback'])->name('staff.feedback');
    Route::patch('/parvaldiba/pasakumi/{event}/slegt-atsauksmes', [EventManagementController::class, 'closeFeedback'])->name('staff.feedback.close');
    Route::patch('/parvaldiba/pasakumi/{event}/atvert-atsauksmes', [EventManagementController::class, 'reopenFeedback'])->name('staff.feedback.reopen');
});
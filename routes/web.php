<?php

use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\MeetingController;
use Illuminate\Support\Facades\Route;

// Auth routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register')->middleware('guest');
Route::post('/register', [RegisterController::class, 'register'])->middleware('guest');

// Protected profile routes
Route::prefix('profile')->middleware('auth')->group(function () {
    Route::get('/', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('change-password', [ProfileController::class, 'editPassword'])->name('profile.change-password');
    Route::put('change-password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');
});

// Protected evaluation routes
Route::prefix('evaluation')->middleware('auth')->group(function () {
    Route::get('/', [EvaluationController::class, 'index'])->name('evaluation.index');
    Route::get('create', [EvaluationController::class, 'create'])->name('evaluation.create');
    Route::post('/', [EvaluationController::class, 'store'])->name('evaluation.store');
    Route::get('{session}', [EvaluationController::class, 'results'])->name('evaluation.results');
});

// Protected meeting routes
Route::middleware('auth')->group(function () {
    Route::get('evaluation/{evaluation}/meeting', [MeetingController::class, 'show'])->name('meeting.show');
    Route::post('evaluation/{evaluation}/meeting/create', [MeetingController::class, 'createMeeting'])->name('meeting.create');
    Route::post('evaluation/{evaluation}/meeting/start', [MeetingController::class, 'start'])->name('meeting.start');
    Route::post('evaluation/{evaluation}/meeting/end', [MeetingController::class, 'end'])->name('meeting.end');
    Route::get('evaluation/{evaluation}/meeting/fact-checks', [MeetingController::class, 'factChecks'])->name('meeting.fact-checks');
});

// API routes
Route::prefix('api/evaluation')->middleware('auth')->group(function () {
    Route::post('evaluate', [EvaluationController::class, 'startEvaluation'])->name('api.evaluation.start');
    Route::get('{session}', [EvaluationController::class, 'getResults'])->name('api.evaluation.results');
});

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Static pages
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

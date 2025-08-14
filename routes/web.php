<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserProfileController;


use App\Models\TeamMember;

Route::get('/team', function () {
    $teamMembers = TeamMember::all();
    return view('team.index', compact('teamMembers'));
})->name('team.index');


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [UserProfileController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/address/save', [UserProfileController::class, 'saveAddress'])->name('user.address.save');
    Route::post('/dashboard/profile-picture', [UserProfileController::class, 'updateProfilePicture'])->name('user.profile-picture');
    Route::post('/dashboard/rank', [UserProfileController::class, 'saveRank'])->name('user.rank.save');
});

Route::get('/dashboard', [UserProfileController::class, 'index'])->name('dashboard');
Route::post('/address/save', [UserProfileController::class, 'saveAddress'])->name('saveAddress');
Route::post('/address/set-preferred/{id}', [UserProfileController::class, 'setPreferredAddress'])->name('setPreferredAddress');

use App\Livewire\WorkIndex;
use App\Livewire\WorkShow;

Route::get('/works', WorkIndex::class)->name('work.index');
Route::get('/works/{work}', WorkShow::class)->name('work.show');


use App\Http\Controllers\NewsController;

Route::prefix('news')->name('news.')->group(function () {
    Route::get('/', [NewsController::class, 'index'])->name('index');
    Route::get('/{id}', [NewsController::class, 'show'])->name('show');
});

use App\Http\Controllers\CategoryController;

Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('category.show');

// web.php
Route::post('/news/{newsId}/react', [NewsController::class, 'react'])->name('news.react');



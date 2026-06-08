<?php

use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\RequirementController;
use App\Http\Controllers\Admin\SchoolController as AdminSchoolController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\SchoolController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', fn() => view('main'))->name('main');
Route::get('about', fn() => view('about'))->name('about');
Route::get('map', function () {
    $schools = \App\Models\School::select('name', 'slug', 'type', 'latitude', 'longitude', 'address')
        ->whereNotNull('latitude')->whereNotNull('longitude')->get();
    $mapSchools = $schools->map(function ($s) {
        return ['name' => $s->name, 'slug' => $s->slug, 'type' => $s->type, 'location' => [$s->longitude, $s->latitude], 'address' => $s->address];
    })->values();
    return view('map', compact('mapSchools'));
})->name('map');

Route::get('/schools', [SchoolController::class, 'index'])->name('schools.index');
Route::get('/schools/{school:slug}', [SchoolController::class, 'show'])->name('schools.show');

Route::get('/recommendations', [RecommendationController::class, 'showForm'])->name('recommendations.show');
Route::get('/recommendations/fetch', [RecommendationController::class, 'fetchRecommendations'])->name('recommendations.fetch');

// Admin
Route::prefix('admin')->middleware(['auth', 'can:view-admin-panel'])->name('admin.')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');
    Route::resource('schools', AdminSchoolController::class);
    Route::resource('programs', ProgramController::class);
    Route::resource('requirements', RequirementController::class);
    Route::resource('users', AdminUserController::class);
});

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

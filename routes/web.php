<?php

use Illuminate\Support\Facades\Route;
// Controllers used for public routes
use App\Http\Controllers\SchoolController; // For public /schools and /schools/{slug}
use App\Http\Controllers\SchoolListController; // For /rizwoods, /cts, /cec (if still needed)
use App\Http\Controllers\UniversityController; // If needed
use App\Http\Controllers\RecommendationController; // Assuming you create this controller
// Breeze Profile Controller
use App\Http\Controllers\ProfileController;



// Admin Controllers (Imported with aliases where specified)
use App\Http\Controllers\Admin\SchoolController as AdminSchoolController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\RequirementController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- Public Routes ---

// Root route - Redirects to the public school list (kept the first definition)
Route::get('/', function () {
    return view('main');
})->name('main');

// Other static public pages (if needed)
Route::get('univ', function () {
    return view('univ');
})->name('univ');
// Route::get('school', function () { return view('school'); })->name('school'); // Likely conflicts with /schools, commented out
Route::get('final', function () {
    return view('final');
});

Route::get('about', function () {
    return view('about');
})->name('about');

Route::get('school', function () {
    return view('school');
})->name('school');

// Route::get('/footer', function () { return view('layouts.footer'); }); // Usually not needed

// Other public controller routes (if needed)
Route::get('/universities', [UniversityController::class, 'index'])->name('universities.index');

// Original specific school routes (if still needed, otherwise remove)
Route::get('/rizwoods', [SchoolListController::class, 'rizwoods'])->name('schooList.rizwoods');
Route::get('/cts', [SchoolListController::class, 'cts'])->name('schooList.cts');
Route::get('/cec', [SchoolListController::class, 'cec'])->name('schooList.cec');

// Dynamic Public School List & Detail Routes (using the non-admin controller)
Route::get('/schools', [SchoolController::class, 'index'])->name('schools.index');
Route::get('/schools/{school:slug}', [SchoolController::class, 'show'])->name('schools.show');




// --- Admin Routes ---
Route::prefix('admin')
    ->middleware(['auth']) // Group protected by login
    ->name('admin.')      // Route names prefixed with admin.
    ->group(function () { // Only ONE admin group definition

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Resource routes pointing to ADMIN controllers
        Route::resource('schools', AdminSchoolController::class);
        Route::resource('programs', ProgramController::class);
        Route::resource('requirements', RequirementController::class);
        Route::resource('users', AdminUserController::class);
    });




// --- Breeze Default / Profile Routes ---

// Default Breeze dashboard route (requires auth, separate from admin dashboard)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'can:view-admin-panel'])->name('dashboard'); // Note: Name conflicts with admin.dashboard - consider renaming one

// Profile routes (require auth)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});




     Route::middleware('web')->group(function () { // <-- Add this wrapper
        Route::get('/recommendations', [RecommendationController::class, 'showForm'])->name('recommendations.show');
        Route::get('/recommendations/fetch', [RecommendationController::class, 'fetchRecommendations'])->name('recommendations.fetch');
    }); // <-- Add closing brace and semicolon
// We likely don't need the /schools/find route anymore for this specific workflow
// Route::get('/schools/find', ...)->name('schools.find'); // Can be commented out or removed if unused

// --- Breeze Authentication Routes (Login, Register, etc.) ---
require __DIR__ . '/auth.php';




// FLASK API

// Route to initially display the skill selection form/page
// 1. Route to display the initial skill selection form

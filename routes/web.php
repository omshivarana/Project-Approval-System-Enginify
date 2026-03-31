<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [ProjectController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');





    Route::get('/project-submit-form', [ProjectController::class, 'index'])->name('project-submit-form');
    Route::post('/project-submit-form', [ProjectController::class, 'store'])->name('project-submit-store');
    Route::get('/project-listing', [ProjectController::class, 'projectListing'])->name('project-listing');
    Route::get('/project-listing-pending', [ProjectController::class, 'projectListingPending'])->name('project-listing-pending');
    Route::get('/project-listing-approved', [ProjectController::class, 'projectListingApproved'])->name('project-listing-approved');
    Route::get('/project-listing-rejected', [ProjectController::class, 'projectListingRejected'])->name('project-listing-rejected');




    Route::post('/project/update-status/{id?}', [ProjectController::class, 'updateStatus'])->name('project.updateStatus');
    Route::post('/project/bulk-update', [ProjectController::class, 'bulkUpdate'])->name('project.bulkUpdate');

});

require __DIR__ . '/auth.php';

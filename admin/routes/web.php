<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\CampaignController;


Route::get('/register', [AdminController::class, 'register']);
Route::get('/', [AdminController::class, 'loginpage'])->name('login');
Route::post('/', [AdminController::class, 'login'])->name('user.login');

//protected route
Route::middleware(['auth', 'admin'])->group(function () {
Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
 Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns.index');
    Route::get('/campaigns/{campaign}/edit', [CampaignController::class, 'edit'])->name('campaigns.edit');
    Route::put('/campaigns/{campaign}', [CampaignController::class, 'update'])->name('campaigns.update');
    Route::delete('/campaigns/{campaign}', [CampaignController::class, 'destroy'])->name('campaigns.destroy');
// Campaign management routes
Route::resource('campaigns', CampaignController::class)->except(['create', 'store', 'show']);
    
    // AJAX route for status update
Route::post('/campaigns/{campaign}/status', [CampaignController::class, 'updateStatus'])->name('campaigns.update-status');

});
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\GaleriController;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;




Route::get('/', function () {
    return view('pages.welcome');
})->name('home');
Route::get('/profil-desa', [ProfileController::class, 'index'])->name('profil');
use App\Http\Controllers\AparaturController;
use App\Livewire\PpidPage;

Route::get('/aparatur', [AparaturController::class, 'index'])->name('aparatur');
Route::get('/aparatur/{aparatur}', [AparaturController::class, 'show'])->name('aparatur.show');
Route::get('/organisasi', [AparaturController::class, 'organisasi'])->name('organisasi');
Route::get('/ppid', [PpidPage::class, 'render'])->name('ppid');
// Berita, Agenda, Galeri, Kontak publik
Route::get('/berita', [BeritaController::class, 'public'])->name('berita');
Route::get('/agenda', [AgendaController::class, 'public'])->name('agenda');
Route::get('/galeri', [GaleriController::class, 'public'])->name('galeri');
Route::view('/kontak', 'pages.kontak')->name('kontak');


/*
|--------------------------------------------------------------------------
| Admin / Dashboard Routes (untuk aparatur desa)
|--------------------------------------------------------------------------
*/


Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');


    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');

    // CRUD Profil
    Route::get('profil-desa/edit', [ProfileController::class, 'edit'])->name('profil-desa.edit');
    Route::put('profil-desa', [ProfileController::class, 'update'])->name('profil-desa.update');

    Route::resource('agenda', AgendaController::class)->only(['index']);
    Route::resource('berita', BeritaController::class)->only(['index']);
    Route::resource('galeri', GaleriController::class)->only(['index']);

    // Admin CRUD untuk Aparatur
    Route::get('admin/aparatur', [AparaturController::class, 'adminIndex'])->name('admin.aparatur.index');
    Route::get('admin/aparatur/create', [AparaturController::class, 'create'])->name('admin.aparatur.create');
    Route::post('admin/aparatur', [AparaturController::class, 'store'])->name('admin.aparatur.store');
    Route::get('admin/aparatur/{aparatur}/edit', [AparaturController::class, 'edit'])->name('admin.aparatur.edit');
    Route::put('admin/aparatur/{aparatur}', [AparaturController::class, 'update'])->name('admin.aparatur.update');
    Route::delete('admin/aparatur/{aparatur}', [AparaturController::class, 'destroy'])->name('admin.aparatur.destroy');
});

require __DIR__ . '/auth.php';

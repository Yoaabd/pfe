<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProjetController;
use App\Http\Controllers\SurveillantController;
use App\Http\Controllers\CmpController;
use App\Http\Controllers\EntrepriseController;

// صفحات عامة
Route::get('welcome', fn() => view('welcome'));
Route::get('/login', fn() => view('login'))->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// صفحات تتطلب تسجيل الدخول
Route::middleware('auth')->group(function () {
    Route::get('/admin-dashboard', fn() => view('admin-dashboard'))->name('admin-dashboard');
    Route::get('/cmp-dashboard', fn() => view('cmp-dashboard'));
    Route::get('/surveillant-dashboard', fn() => view('surveillant-dashboard'));
    Route::get('/entrepreneur-dashboard', fn() => view('entrepreneur-dashboard'));

    // Comptes (Users)
    Route::get('/comptes', [UserController::class, 'index'])->name('comptes');
    Route::resource('users', UserController::class)->except(['create', 'show']);

    Route::resource('users', UserController::class);
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('user.destroy');


    // Projets
    Route::get('/projets', [ProjetController::class, 'index'])->name('projets.index');
    Route::post('/projets', [ProjetController::class, 'store'])->name('projets.store');
    Route::get('/projets/{projet}/edit', [ProjetController::class, 'edit'])->name('projets.edit');
    Route::put('/projets/{projet}', [ProjetController::class, 'update'])->name('projets.update');
    Route::delete('/projets/{projet}', [ProjetController::class, 'destroy'])->name('projets.destroy');

    // Surveillants
    Route::get('/surveillants', [SurveillantController::class, 'index'])->name('surveillants.index');
    Route::post('/surveillants', [SurveillantController::class, 'store'])->name('surveillants.store');
    Route::get('/surveillants/{surveillant}/edit', [SurveillantController::class, 'edit'])->name('surveillants.edit');
    Route::put('/surveillants/{id}', [SurveillantController::class, 'update'])->name('surveillants.update');
    Route::delete('/surveillants/{id}', [SurveillantController::class, 'destroy'])->name('surveillants.destroy');

    // CMP
    Route::get('/cmps', [CmpController::class, 'index'])->name('cmps.index');
    Route::post('/cmps', [CmpController::class, 'store'])->name('cmps.store');
    Route::get('/cmps/{cmp}/edit', [CmpController::class, 'edit'])->name('cmps.edit');
    Route::put('/cmps/{id}', [CmpController::class, 'update'])->name('cmps.update');
    Route::delete('/cmps/{id}', [CmpController::class, 'destroy'])->name('cmps.destroy');

    // Entreprise
    Route::get('/entreprises', [EntrepriseController::class, 'index'])->name('entreprises.index');
    Route::post('/entreprises', [EntrepriseController::class, 'store'])->name('entreprises.store');
    Route::get('/entreprises/{entreprise}/edit', [EntrepriseController::class, 'edit'])->name('entreprises.edit');
    Route::put('/entreprises/{entreprise}', [EntrepriseController::class, 'update'])->name('entreprises.update');
    Route::delete('/entreprises/{entreprise}', [EntrepriseController::class, 'destroy'])->name('entreprises.destroy');
});






























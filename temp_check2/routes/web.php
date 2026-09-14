<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\AbonnementController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminAuthController;

// ============================================================
// PUBLIC
// ============================================================

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/profile', function () {
    return view('profile');
})->middleware('auth')->name('profile.edit');
// ============================================================
// COMMERÇANT — connecté (guard "web" par défaut)
// ============================================================

Route::middleware('auth')->group(function () {

    // Abonnement — toujours accessible, même expiré (sinon impossible de payer/renouveler)
    Route::get('/abonnement', [AbonnementController::class, 'index'])->name('abonnement.index');
    Route::post('/abonnement/activer', [AbonnementController::class, 'activer'])->name('abonnement.activer');

    // Dashboard — consultation toujours possible, même abonnement expiré (lecture seule)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil — modifications autorisées pour un utilisateur connecté, même si l'abonnement est expiré
    Route::post('/profile/complete', [ProfileController::class, 'complete'])->name('profile.complete');
    Route::post('/profile/password', [ProfileController::class, 'modifierMotDePasse'])->name('profile.password');
});

Route::middleware(['auth', 'abonnement.actif'])->group(function () {
    // Actions bloquées si l'abonnement/essai a expiré
    Route::post('/operations', [DashboardController::class, 'storeOperation'])->name('operations.store');
});



Route::middleware(['auth', 'abonnement.actif', 'throttle:30,1'])->group(function () {
    Route::post('/assistant/analyser', [AssistantController::class, 'analyser'])->name('assistant.analyser');
    Route::post('/assistant/confirmer', [AssistantController::class, 'confirmer'])->name('assistant.confirmer');
});

require __DIR__.'/auth.php';

// ============================================================
// ADMIN — espace totalement séparé (guard "admin")
// ============================================================

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AdminAuthController::class, 'creer'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'connecter'])->name('connecter');
    Route::post('/logout', [AdminAuthController::class, 'deconnecter'])->name('logout');

    Route::middleware('auth:admin')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/utilisateurs', [AdminController::class, 'utilisateurs'])->name('utilisateurs');
    });
});


// ============================================================
// CRON EXTERNE (cron-job.org) — route publique protégée par token
// ============================================================

Route::get('/cron/quotidien/{token}', function ($token) {
    if (!hash_equals(config('services.cron_secret'), $token)) {
    abort(403);
}

    $sansOperationAujourdhui = \App\Models\User::where('is_admin', false)
        ->whereDoesntHave('operations', fn($q) => $q->whereDate('date_operation', today()))
        ->get();

    foreach ($sansOperationAujourdhui as $user) {
        // TODO : déclencher la notification
    }

    return response('OK', 200);
});
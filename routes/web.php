<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MarketController;
use App\Http\Controllers\PlanningController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\ApprovalsController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('landing'); // resources/views/landing.blade.php
})->name('home');

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Marché
    Route::get('/market', [MarketController::class, 'index'])->name('market.index');
    Route::post('/market/{shift}/claim', [MarketController::class, 'claim'])->name('market.claim');
    Route::post('/market/{shift}/unclaim', [MarketController::class, 'unclaim'])->name('market.unclaim');

    // Planning
    Route::get('/planning', PlanningController::class)->name('planning');

    // CRUD Shifts (minimal)
    Route::get('/shifts/create', [ShiftController::class, 'create'])->name('shifts.create');
    Route::post('/shifts', [ShiftController::class, 'store'])->name('shifts.store');
    Route::get('/shifts/{shift}/edit', [ShiftController::class, 'edit'])->name('shifts.edit');
    Route::put('/shifts/{shift}', [ShiftController::class, 'update'])->name('shifts.update');
    Route::delete('/shifts/{shift}', [ShiftController::class, 'destroy'])->name('shifts.destroy');

    // Rapports
    Route::get('/reports', ReportsController::class)->name('reports');

    // ✅ Team — visible par tous les utilisateurs connectés (lecture seule)
    Route::get('/team', TeamController::class)->name('team');

    // Approbations + actions Team réservées Manager/Admin
    Route::middleware('role:Manager|Admin')->group(function () {
        Route::get('/approvals', [ApprovalsController::class, 'index'])->name('approvals.index');
        Route::post('/approvals/{booking}/approve', [ApprovalsController::class, 'approve'])->name('approvals.approve');
        Route::post('/approvals/{booking}/reject',  [ApprovalsController::class, 'reject'])->name('approvals.reject');

        // 👉 seule l’action de modification des rôles reste protégée
        Route::post('/team/{user}/role', [TeamController::class, 'setRole'])->name('team.setRole');
    });

    // Pointage
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::post('/{shift}/in',  [AttendanceController::class, 'clockIn'])->name('in');
        Route::post('/{shift}/out', [AttendanceController::class, 'clockOut'])->name('out');
    });

    // Notifications
    Route::get('/notifications', function () {
        $user = auth()->user();
        return view('notifications.index', [
            'unread' => $user->unreadNotifications()->latest()->get(),
            'all'    => $user->notifications()->latest()->limit(50)->get(),
        ]);
    })->name('notifications.index');

    Route::post('/notifications/mark-all-read', function () {
        $user = auth()->user();
        $user->unreadNotifications->markAsRead();
        return back()->with('success', 'Toutes les notifications ont été lues.');
    })->name('notifications.markAllRead');

    Route::post('/notifications/{id}/mark-read', function (Request $request, string $id) {
        $n = auth()->user()->notifications()->where('id', $id)->firstOrFail();
        $n->markAsRead();
        return back()->with('success', 'Notification marquée comme lue.');
    })->name('notifications.markRead');

    // Profil
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::delete('/profile/avatar', [ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');
    Route::post('/profile/notifications', [ProfileController::class, 'updateNotifications'])->name('profile.notifications');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

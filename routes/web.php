<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicAppointmentController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\ServiceController;
use App\Models\Reminder;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::prefix('c')->name('public.appointments.')->group(function () {
    Route::get('{token}', [PublicAppointmentController::class, 'show'])->name('show');
    Route::post('{token}/confirm', [PublicAppointmentController::class, 'confirm'])->name('confirm');
    Route::post('{token}/cancel', [PublicAppointmentController::class, 'cancel'])->name('cancel');
});

Route::get('/dashboard', function (Request $request) {
    $user = $request->user();

    return Inertia::render('Dashboard', [
        'stats' => [
            'patients' => $user->patients()->count(),
            'services_active' => $user->services()->where('active', true)->count(),
            'appointments_this_week' => $user->appointments()
                ->whereBetween('starts_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->whereNotIn('status', ['cancelled'])
                ->count(),
            'appointments_today' => $user->appointments()
                ->whereDate('starts_at', today())
                ->whereNotIn('status', ['cancelled'])
                ->count(),
            'reminders_sent' => Reminder::whereHas('appointment', fn ($q) => $q->where('user_id', $user->id))
                ->where('status', 'sent')
                ->count(),
            'reminders_pending' => Reminder::whereHas('appointment', fn ($q) => $q->where('user_id', $user->id))
                ->where('status', 'pending')
                ->count(),
        ],
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('patients', PatientController::class)->except(['show']);
    Route::resource('services', ServiceController::class)->except(['show']);

    Route::resource('appointments', AppointmentController::class)
        ->except(['show', 'create', 'edit']);
    Route::patch('appointments/{appointment}/move', [AppointmentController::class, 'move'])
        ->name('appointments.move');

    Route::get('reminders', [ReminderController::class, 'index'])->name('reminders.index');
    Route::post('reminders/dispatch-all', [ReminderController::class, 'dispatchAll'])
        ->name('reminders.dispatch-all');
});

require __DIR__.'/auth.php';

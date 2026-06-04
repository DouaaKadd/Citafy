<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Inertia\Inertia;

class ReminderController extends Controller
{
    public function index(Request $request)
    {
        $reminders = Reminder::query()
            ->whereHas('appointment', fn ($q) => $q->where('user_id', $request->user()->id))
            ->with([
                'appointment.patient:id,first_name,last_name',
                'appointment.service:id,name,color',
            ])
            ->orderByDesc('scheduled_for')
            ->paginate(20);

        $pendingCount = Reminder::query()
            ->whereHas('appointment', fn ($q) => $q->where('user_id', $request->user()->id))
            ->where('status', 'pending')
            ->count();

        return Inertia::render('Reminders/Index', [
            'reminders' => $reminders,
            'pendingCount' => $pendingCount,
        ]);
    }

    public function dispatchAll()
    {
        Artisan::call('reminders:dispatch', ['--force' => true]);

        return back()->with('success', 'Recordatorios pendientes procesados.');
    }
}

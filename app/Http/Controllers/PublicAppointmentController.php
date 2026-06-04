<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Support\Carbon;
use Inertia\Inertia;


class PublicAppointmentController extends Controller
{
    public function show(string $token)
    {
        $appointment = Appointment::query()
            ->with([
                'patient:id,first_name,last_name',
                'service:id,name,duration_minutes,price,color',
                'user:id,name',
            ])
            ->where('public_token', $token)
            ->firstOrFail();

        return Inertia::render('Public/Appointment', [
            'appointment' => $appointment,
        ]);
    }

    public function confirm(string $token)
    {
        $appointment = Appointment::where('public_token', $token)->firstOrFail();

        if ($appointment->status !== 'scheduled') {
            return back()->with('error', 'Esta cita ya no se puede confirmar.');
        }

        $appointment->update([
            'status' => 'confirmed',
            'confirmed_at' => Carbon::now(),
        ]);

        return back()->with('success', '¡Cita confirmada! Te esperamos.');
    }

    public function cancel(string $token)
    {
        $appointment = Appointment::where('public_token', $token)->firstOrFail();

        if (! in_array($appointment->status, ['scheduled', 'confirmed'])) {
            return back()->with('error', 'Esta cita ya no se puede cancelar.');
        }

        $appointment->update(['status' => 'cancelled']);

        return back()->with('success', 'Cita cancelada. Hemos liberado tu hueco.');
    }
}

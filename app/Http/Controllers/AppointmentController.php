<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->query('start')
            ? Carbon::parse($request->query('start'))
            : now()->startOfMonth()->subWeek();

        $end = $request->query('end')
            ? Carbon::parse($request->query('end'))
            : now()->endOfMonth()->addWeek();

        $appointments = $request->user()->appointments()
            ->with([
                'patient:id,first_name,last_name,phone',
                'service:id,name,color,duration_minutes,price',
            ])
            ->whereBetween('starts_at', [$start, $end])
            ->orderBy('starts_at')
            ->get();

        $patients = $request->user()->patients()
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get(['id', 'first_name', 'last_name']);

        $services = $request->user()->services()
            ->where('active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'color', 'duration_minutes', 'price']);

        return Inertia::render('Appointments/Index', [
            'appointments' => $appointments,
            'patients' => $patients,
            'services' => $services,
        ]);
    }

    public function store(StoreAppointmentRequest $request)
    {
        $data = $request->validated();

        $service = $request->user()->services()->findOrFail($data['service_id']);
        $startsAt = Carbon::parse($data['starts_at']);

        $request->user()->appointments()->create([
            'patient_id' => $data['patient_id'],
            'service_id' => $service->id,
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addMinutes($service->duration_minutes),
            'notes' => $data['notes'] ?? null,
        ]);

        return back()->with('success', 'Cita creada correctamente.');
    }

    public function update(UpdateAppointmentRequest $request, Appointment $appointment)
    {
        $data = $request->validated();

        $service = $request->user()->services()->findOrFail($data['service_id']);
        $startsAt = Carbon::parse($data['starts_at']);

        $appointment->update([
            'patient_id' => $data['patient_id'],
            'service_id' => $service->id,
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addMinutes($service->duration_minutes),
            'status' => $data['status'],
            'notes' => $data['notes'] ?? null,
        ]);

        return back()->with('success', 'Cita actualizada.');
    }

    public function move(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
        ]);

        $appointment->update($data);

        return response()->json([
            'id' => $appointment->id,
            'starts_at' => $appointment->starts_at,
            'ends_at' => $appointment->ends_at,
        ]);
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return back()->with('success', 'Cita eliminada.');
    }
}

<?php

namespace App\Observers;

use App\Models\Appointment;

class AppointmentObserver
{
    public function created(Appointment $appointment): void
    {
        $this->createReminder($appointment);
    }

    public function updated(Appointment $appointment): void
    {
        if ($appointment->wasChanged('status') && $appointment->status === 'cancelled') {
            $appointment->reminders()
                ->where('status', 'pending')
                ->update(['status' => 'cancelled']);
            return;
        }

        if (
            $appointment->wasChanged('status')
            && $appointment->getOriginal('status') === 'cancelled'
            && in_array($appointment->status, ['scheduled', 'confirmed'])
        ) {
            $this->createReminder($appointment);
            return;
        }

        if ($appointment->wasChanged('starts_at')) {
            $newScheduledFor = $appointment->starts_at->copy()->subHours(24);

            $updated = $appointment->reminders()
                ->where('status', 'pending')
                ->update(['scheduled_for' => $newScheduledFor]);

            if ($updated === 0) {
                $this->createReminder($appointment);
            }
        }
    }

    private function createReminder(Appointment $appointment): void
    {
        if (in_array($appointment->status, ['cancelled', 'completed'])) {
            return;
        }

        $appointment->reminders()->create([
            'channel' => 'whatsapp',
            'scheduled_for' => $appointment->starts_at->copy()->subHours(24),
            'status' => 'pending',
        ]);
    }
}

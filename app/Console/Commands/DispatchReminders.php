<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use App\Models\Reminder;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;

class DispatchReminders extends Command
{
    protected $signature = 'reminders:dispatch
        {--force : Process all pending reminders regardless of scheduled_for (demo mode)}';

    protected $description = 'Procesa los recordatorios pendientes y simula su envío por WhatsApp.';

    public function handle(): int
    {
        $query = Reminder::query()
            ->with(['appointment.patient', 'appointment.service'])
            ->where('status', 'pending');

        if (! $this->option('force')) {
            $query->where('scheduled_for', '<=', Carbon::now());
        }

        $reminders = $query->get();

        if ($reminders->isEmpty()) {
            $this->info('No hay recordatorios pendientes que procesar.');
            return self::SUCCESS;
        }

        $sent = 0;
        $cancelled = 0;

        foreach ($reminders as $reminder) {
            $appointment = $reminder->appointment;

            if (! $appointment || $appointment->status === 'cancelled') {
                $reminder->update(['status' => 'cancelled']);
                $cancelled++;
                continue;
            }

            $reminder->update([
                'status' => 'sent',
                'sent_at' => Carbon::now(),
                'payload' => $this->buildMessage($appointment),
            ]);

            $appointment->forceFill(['reminder_sent_at' => Carbon::now()])->saveQuietly();
            $sent++;
        }

        $this->info("Recordatorios procesados: {$sent} enviados, {$cancelled} cancelados.");
        return self::SUCCESS;
    }

    private function buildMessage(Appointment $appointment): string
    {
        $url = URL::route('public.appointments.show', $appointment->public_token);
        $date = $appointment->starts_at->locale('es')->isoFormat('dddd D [de] MMMM [a las] HH:mm');

        return sprintf(
            "Hola %s, te recordamos tu cita el %s para %s.\n\nConfirma o reprograma aquí: %s",
            $appointment->patient->first_name,
            $date,
            $appointment->service->name,
            $url
        );
    }
}

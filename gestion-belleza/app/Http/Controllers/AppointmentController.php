<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\Client;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Inertia\Inertia; // Usaremos Inertia para renderizar las vistas Vue más adelante

class AppointmentController extends Controller
{
    // Mostrar formulario de agendamiento (RF A1)
    public function index()
    {
        // Enviamos a la vista la lista de servicios y clientes para los selects (RF A2)
        return Inertia::render('Appointments/Create', [
            'services' => Service::where('is_active', true)->get(),
            'clients' => Client::all()
        ]);
    }

    // Guardar la Cita (Aquí está toda la lógica pesada)
    public function store(Request $request)
    {
        // 1. Validaciones básicas
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'service_ids' => 'required|array', // Array porque son Servicios Múltiples (RF A3)
            'scheduled_at' => 'required|date|after:now', // Fecha futura
        ]);

        // 2. Calcular duración total y precio (RF A8)
        $services = Service::whereIn('id', $request->service_ids)->get();
        $totalDuration = $services->sum('duration_minutes');
        $totalPrice = $services->sum('price');

        // 3. Calcular hora de fin
        $startTime = Carbon::parse($request->scheduled_at);
        $endTime = $startTime->copy()->addMinutes($totalDuration);

        // 4. VALIDAR DISPONIBILIDAD (RF A5, RF A6)
        // Buscamos si existe alguna cita que se solape con el horario deseado
        // "Que empiece antes de que yo termine Y termine después de que yo empiece"
        $conflict = Appointment::where('status', '!=', 'cancelled')
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where('scheduled_at', '<', $endTime)
                      ->where('end_time', '>', $startTime);
            })->exists();

        if ($conflict) {
            // Si hay conflicto, devolvemos error (RF A6 - Restricción Horaria)
            return back()->withErrors(['scheduled_at' => 'Ya existe una cita asignada en este horario.']);
        }

        // 5. Crear la Cita (RF A4 - Guardar ID del usuario logueado)
        $appointment = Appointment::create([
            'client_id' => $request->client_id,
            'user_id' => auth()->id(), // El admin que está creando la cita
            'scheduled_at' => $startTime,
            'end_time' => $endTime,
            'total_price' => $totalPrice,
            'status' => 'confirmed' // O 'pending' según prefieras
        ]);

        // 6. Guardar la relación en la tabla pivote (RF A3)
        foreach ($services as $service) {
            $appointment->services()->attach($service->id, [
                'price_at_appointment' => $service->price
            ]);
        }

        // 7. (Opcional para el futuro) Aquí iría la lógica de Notificaciones (RF A10)

        return redirect()->route('appointments.index')->with('success', 'Cita agendada correctamente.');
    }
}
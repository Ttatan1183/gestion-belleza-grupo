<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ClientController extends Controller
{
    /**
     * Muestra la lista de clientes y permite buscar.
     * Requisito: RF B4 (Búsqueda de Cliente)
     */
    public function index(Request $request)
    {
        $query = Client::query();

        // Lógica de búsqueda: Si envían algo en la barra de búsqueda...
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('cedula', 'like', "%{$search}%") // Buscar por cédula es clave
                  ->orWhere('alias', 'like', "%{$search}%");
            });
        }

        return Inertia::render('Clients/Index', [
            // Paginamos de 10 en 10 para que la app móvil no se sature
            'clients' => $query->latest()->paginate(10)->withQueryString(),
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * Guarda un nuevo cliente en la BD.
     * Requisito: RF B1 (Registro de Cliente: Nombre, Apellido, Cédula, etc.)
     */
    public function store(Request $request)
    {
        // Validaciones estrictas para que no metan basura a la BD
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'cedula' => 'required|string|max:20|unique:clients,cedula', // Cédula única (RF B1)
            'phone' => 'required|string|max:20', // Vital para recordatorios (RF A10)
            'email' => 'nullable|email|max:255',
            'alias' => 'nullable|string|max:100',
        ]);

        Client::create($validated);

        return redirect()->route('clients.index')
            ->with('success', 'Cliente registrado exitosamente.');
    }

    /**
     * Actualiza los datos de un cliente existente.
     * Requisito: RF B3 (CRUD Clientes - Actualización)
     */
    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            // Ojo: Ignoramos el ID actual para que no de error de "cédula ya existe" al editar el mismo cliente
            'cedula' => 'required|string|max:20|unique:clients,cedula,' . $client->id,
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'alias' => 'nullable|string|max:100',
        ]);

        $client->update($validated);

        return redirect()->route('clients.index')
            ->with('success', 'Datos del cliente actualizados.');
    }

    /**
     * Elimina un cliente (Parte del CRUD).
     */
    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route('clients.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }
}
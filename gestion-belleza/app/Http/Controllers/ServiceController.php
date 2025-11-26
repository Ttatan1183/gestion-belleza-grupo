<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ServiceController extends Controller
{
    public function index()
    {
        return Inertia::render('Services/Index', [
            'services' => Service::where('is_active', true)->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'category' => 'nullable|string'
        ]);

        Service::create($validated);
        return redirect()->back();
    }

    public function destroy(Service $service)
    {
        // Borrado lógico para no romper historiales de citas
        $service->update(['is_active' => false]); 
        return redirect()->back();
    }
}
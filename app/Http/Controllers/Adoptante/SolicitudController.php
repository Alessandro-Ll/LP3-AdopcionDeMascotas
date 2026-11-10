<?php

namespace App\Http\Controllers\Adoptante;

use App\Http\Controllers\Controller;
use App\Models\Mascota;
use App\Models\SolicitudAdopcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SolicitudController extends Controller
{
    public function dashboard()
    {
        $solicitudes = SolicitudAdopcion::with('mascota')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('adoptante.dashboard', compact('solicitudes'));
    }

    public function store(Request $request, $mascotaId)
    {
        $mascota = Mascota::findOrFail($mascotaId);

        if ($mascota->estado !== 'disponible') {
            return back()->with('error', 'La mascota ya no está disponible.');
        }

        SolicitudAdopcion::create([
            'user_id' => Auth::id(),
            'mascota_id' => $mascota->id,
            'fecha_solicitud' => now(),
            'estado' => 'pendiente',
            'observaciones' => $request->input('observaciones', 'Interesado en adopción.'),
        ]);

        return redirect()->route('adoptante.dashboard');
    }
}
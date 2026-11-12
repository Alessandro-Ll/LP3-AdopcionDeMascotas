<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SolicitudAdopcion;
use Illuminate\Http\Request;

class AdminSolicitudController extends Controller
{
    public function dashboard()
    {
        $solicitudes = SolicitudAdopcion::with(['adoptante', 'mascota'])
            ->latest()
            ->get();

        return view('admin.dashboard', compact('solicitudes'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,aprobada,rechazada',
        ]);

        $solicitud = SolicitudAdopcion::findOrFail($id);
        $solicitud->update([
            'estado' => $request->estado,
        ]);

        if ($request->estado === 'aprobada') {
            $solicitud->mascota->update(['estado' => 'adoptado']);
        }

        return back()->with('success', 'Estado de la solicitud actualizado correctamente.');
    }
}
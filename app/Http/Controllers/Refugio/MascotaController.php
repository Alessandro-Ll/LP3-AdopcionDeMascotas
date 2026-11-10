<?php

namespace App\Http\Controllers\Refugio;

use App\Http\Controllers\Controller;
use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MascotaController extends Controller
{
    // Dashboard / Listado de mascotas registradas por el refugio autenticado
    public function dashboard()
    {
        $mascotas = Mascota::where('user_id', Auth::id())->latest()->get();
        return view('refugio.dashboard', compact('mascotas'));
    }

    // Formulario para registrar una nueva mascota
    public function create()
    {
        return view('refugio.mascotas.create');
    }

    // Guardar una nueva mascota en BD
    public function store(Request $request)
    {
        $request->validate([
            'nombre'      => 'required|string|max:100',
            'especie'     => 'required|string|max:50',
            'raza'        => 'required|string|max:50',
            'edad'        => 'required|integer|min:0',
            'sexo'        => 'required|in:Macho,Hembra',
            'descripcion' => 'required|string',
            'caracter'    => 'required|string',
            'requisitos'  => 'required|string',
            'imagen'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagenPath = null;
        if ($request->hasFile('imagen')) {
            $imagenPath = $request->file('imagen')->store('mascotas', 'public');
        }

        Mascota::create([
            'user_id'     => Auth::id(),
            'nombre'      => $request->nombre,
            'especie'     => $request->especie,
            'raza'        => $request->raza,
            'edad'        => $request->edad,
            'sexo'        => $request->sexo,
            'descripcion' => $request->descripcion,
            'caracter'    => $request->caracter,
            'requisitos'  => $request->requisitos,
            'imagen'      => $imagenPath,
            'estado'      => 'disponible',
        ]);

        return redirect()->route('refugio.dashboard')->with('success', '¡Mascota registrada correctamente!');
    }

    // Formulario para editar una mascota existente
    public function edit($id)
    {
        $mascota = Mascota::where('user_id', Auth::id())->findOrFail($id);
        return view('refugio.mascotas.edit', compact('mascota'));
    }

    // Actualizar los datos de una mascota en BD
    public function update(Request $request, $id)
    {
        $mascota = Mascota::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'nombre'      => 'required|string|max:100',
            'especie'     => 'required|string|max:50',
            'raza'        => 'required|string|max:50',
            'edad'        => 'required|integer|min:0',
            'sexo'        => 'required|in:Macho,Hembra',
            'descripcion' => 'required|string',
            'caracter'    => 'required|string',
            'requisitos'  => 'required|string',
            'estado'      => 'required|in:disponible,en_proceso,adoptado',
            'imagen'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('imagen')) {
            if ($mascota->imagen) {
                Storage::disk('public')->delete($mascota->imagen);
            }
            $mascota->imagen = $request->file('imagen')->store('mascotas', 'public');
        }

        $mascota->update([
            'nombre'      => $request->nombre,
            'especie'     => $request->especie,
            'raza'        => $request->raza,
            'edad'        => $request->edad,
            'sexo'        => $request->sexo,
            'descripcion' => $request->descripcion,
            'caracter'    => $request->caracter,
            'requisitos'  => $request->requisitos,
            'estado'      => $request->estado,
        ]);

        return redirect()->route('refugio.dashboard')->with('success', '¡Mascota actualizada correctamente!');
    }

    // Eliminar una mascota
    public function destroy($id)
    {
        $mascota = Mascota::where('user_id', Auth::id())->findOrFail($id);

        if ($mascota->imagen) {
            Storage::disk('public')->delete($mascota->imagen);
        }

        $mascota->delete();

        return redirect()->route('refugio.dashboard');
    }
}
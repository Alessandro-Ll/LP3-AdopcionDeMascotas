<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Mascota::where('estado', 'disponible');

        if ($request->filled('especie')) {
            $query->where('especie', $request->especie);
        }

        $mascotas = $query->get();

        return view('catalog.index', compact('mascotas'));
    }

    public function show($id)
    {
        $mascota = Mascota::with('refugio')->findOrFail($id);
        return view('catalog.show', compact('mascota'));
    }
}
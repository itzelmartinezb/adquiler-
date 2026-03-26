<?php

namespace App\Http\Controllers;

use App\Models\Tipo;
use Illuminate\Http\Request;

class TipoController extends Controller
{
    public function index()
    {
        $tipos = Tipo::all();
        return view('tipos.index', compact('tipos'));
    }

    public function create()
    {
        return view('tipos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_tipo' => 'required|string|max:255'
        ]);

        Tipo::create($request->all());

        return redirect()->route('tipos.index')
            ->with('success', 'Tipo creado correctamente');
    }

    public function edit(Tipo $tipo)
    {
        return view('tipos.edit', compact('tipo'));
    }

    public function update(Request $request, Tipo $tipo)
    {
        $request->validate([
            'nombre_tipo' => 'required|string|max:255'
        ]);

        $tipo->update($request->all());

        return redirect()->route('tipos.index')
            ->with('success', 'Tipo actualizado correctamente');
    }

    public function destroy(Tipo $tipo)
    {
        $tipo->delete();

        return redirect()->route('tipos.index')
            ->with('success', 'Tipo eliminado correctamente');
    }
}

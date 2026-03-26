<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Renta;

class RentaController extends Controller
{
    public function index()
    {
        $rentas = Renta::all();
        return view('rentas.index', compact('rentas'));
    }

    public function create()
    {
        return view('rentas.create');
    }

    public function store(Request $request)
    {
        Renta::create([
            'cliente' => $request->cliente,
            'correo' => $request->correo,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'fecha_renta' => $request->fecha_renta,
            'fecha_entrega' => $request->fecha_entrega,
            'total' => $request->total
        ]);

        return redirect()->route('rentas.index');
    }

    public function show($id)
    {
        $renta = Renta::findOrFail($id);
        return view('rentas.show', compact('renta'));
    }

    public function edit($id)
    {
        $renta = Renta::findOrFail($id);
        return view('rentas.edit', compact('renta'));
    }

    public function update(Request $request, $id)
    {
        $renta = Renta::findOrFail($id);

        $renta->update([
            'cliente' => $request->cliente,
            'correo' => $request->correo,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'fecha_renta' => $request->fecha_renta,
            'fecha_entrega' => $request->fecha_entrega,
            'total' => $request->total
        ]);

        return redirect()->route('rentas.index');
    }

    public function destroy($id)
    {
        Renta::destroy($id);
        return redirect()->route('rentas.index');
    }

    // 🔥 NUEVO MÉTODO FECHAS
    public function fechas()
    {
        $rentas = Renta::all();
        return view('rentas.fechas', compact('rentas'));
    }
}
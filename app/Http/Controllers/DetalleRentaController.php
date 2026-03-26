<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\DetalleRenta;
use App\Models\Renta;
use App\Models\Articulo;
use Illuminate\Http\Request;

class DetalleRentaController extends Controller
{
    public function create(Renta $renta)
    {
        $articulos = Articulo::all();
        return view('detalle_rentas.create', compact('renta', 'articulos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'renta_id' => 'required|exists:rentas,id',
            'articulo_id' => 'required|exists:articulos,id',
            'cantidad' => 'required|integer|min:1'
        ]);

        $articulo = Articulo::findOrFail($request->articulo_id);

        DetalleRenta::create([
            'renta_id' => $request->renta_id,
            'articulo_id' => $request->articulo_id,
            'cantidad' => $request->cantidad,
            'precio' => $articulo->precio
        ]);

        $renta = Renta::findOrFail($request->renta_id);
        $renta->total += $articulo->precio * $request->cantidad;
        $renta->save();

        return redirect()->route('rentas.index')
            ->with('success', 'Artículo agregado a la renta');
    }
}
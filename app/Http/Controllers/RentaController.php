<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Renta;
use App\Models\DetalleRenta;
use App\Models\Articulo;
use Carbon\Carbon;

class RentaController extends Controller
{
    // Lista todas las rentas
    public function index()
    {
        $rentas = Renta::all();
        return view('rentas.index', compact('rentas'));
    }

    // Formulario para nueva renta
    public function create()
    {
        $articulos = Articulo::all();
        return view('rentas.create', compact('articulos'));
    }

    // Guardar renta y detalles
    public function store(Request $request)
    {
        $request->validate([
            'cliente' => 'required|string|max:255',
            'correo' => 'required|email|max:255',
            'telefono' => 'required|string|max:20',
            'direccion' => 'required|string|max:255',
            'fecha_renta' => 'required|date',
            'fecha_entrega' => 'required|date|after_or_equal:fecha_renta',
            'detalles' => 'required|array',
            'detalles.*.articulo_id' => 'required|exists:articulos,id',
            'detalles.*.cantidad' => 'required|integer|min:1',
        ]);
    
        $renta = Renta::create([
            'cliente' => $request->cliente,
            'correo' => $request->correo,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'fecha_renta' => $request->fecha_renta,
            'fecha_entrega' => $request->fecha_entrega,
            'total' => 0,
        ]);

        $total = 0;

        foreach ($request->detalles as $item) {
            $articulo = Articulo::findOrFail($item['articulo_id']);
            $subtotal = $articulo->precio * $item['cantidad'];
            $total += $subtotal;

            DetalleRenta::create([
                'renta_id' => $renta->id,
                'articulo_id' => $item['articulo_id'],
                'cantidad' => $item['cantidad'],
                'precio_unitario' => $articulo->precio
            ]);
        }

        $renta->total = $total;
        $renta->save();

        return redirect()->route('rentas.show', $renta->id)
                         ->with('success','Renta creada correctamente');
    }

    // Mostrar renta con detalles
    public function show($id)
    {
        $renta = Renta::with('detalles.articulo')->findOrFail($id);
        return view('rentas.show', compact('renta'));
    }

    // Editar renta
    public function edit($id)
    {
        $renta = Renta::with('detalles')->findOrFail($id);
        $articulos = Articulo::all();
        return view('rentas.edit', compact('renta','articulos'));
    }

    // Actualizar renta y detalles
    public function update(Request $request, $id)
    {
        $renta = Renta::findOrFail($id);

        $request->validate([
            'cliente' => 'required|string|max:255',
            'correo' => 'required|email|max:255',
            'telefono' => 'required|string|max:20',
            'direccion' => 'required|string|max:255',
            'fecha_renta' => 'required|date',
            'fecha_entrega' => 'required|date|after_or_equal:fecha_renta',
            'detalles' => 'required|array',
            'detalles.*.articulo_id' => 'required|exists:articulos,id',
            'detalles.*.cantidad' => 'required|integer|min:1',
        ]);

        $renta->update([
            'cliente' => $request->cliente,
            'correo' => $request->correo,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'fecha_renta' => $request->fecha_renta,
            'fecha_entrega' => $request->fecha_entrega,
            'total' => 0,
        ]);

        $renta->detalles()->delete();

        $total = 0;
        foreach($request->detalles as $item){
            $articulo = Articulo::findOrFail($item['articulo_id']);
            $subtotal = $articulo->precio * $item['cantidad'];
            $total += $subtotal;

            DetalleRenta::create([
                'renta_id' => $renta->id,
                'articulo_id' => $item['articulo_id'],
                'cantidad' => $item['cantidad'],
                'precio_unitario' => $articulo->precio
            ]);
        }

        $renta->total = $total;
        $renta->save();

        return redirect()->route('rentas.show', $renta->id)
                         ->with('success','Renta actualizada correctamente');
    }

    // Método para devolver fechas ocupadas para FullCalendar
    public function fechas()
    {
        $rentas = Renta::all();
        $eventos = [];

        foreach ($rentas as $renta) {
            $inicio = Carbon::parse($renta->fecha_renta);
            $fin = Carbon::parse($renta->fecha_entrega);

            if ($fin->lt($inicio)) {
                [$inicio, $fin] = [$fin, $inicio];
            }

            $eventos[] = [
                'start' => $inicio->format('Y-m-d'),
                'end' => $fin->addDay()->format('Y-m-d'),
                'display' => 'background',
                'color' => 'red',
            ];
        }

        return response()->json($eventos);
    }

    public function apiIndex()
    {
        return response()->json(\App\Models\Renta::all());
    }

    public function apiShow($id)
    {
        $renta = \App\Models\Renta::with('detalles.articulo')->findOrFail($id);

        $articulos = $renta->detalles->map(function ($detalle) {
            return [
                'id' => $detalle->id,
                'nombre' => $detalle->articulo->nombre,
                'cantidad' => $detalle->cantidad,
            ];
        });

        return response()->json($articulos);
    }
} // <-- cierre final de la clase, sin líneas en blanco extra
<?php

namespace App\Http\Controllers;

use App\Models\Salida;
use App\Models\Producto;
use App\Models\Movimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalidaController extends Controller
{
    public function index()
    {
        $salidas = Salida::with('user')->orderByDesc('fecha')->get();
        return view('salidas.index', compact('salidas'));
    }

    public function create()
    {
        $productos = Producto::where('estado', true)
                             ->where('stock_actual', '>', 0)->get();
        return view('salidas.create', compact('productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
            'cliente_nombre' => 'required|max:150',
            'cliente_documento' => 'nullable|max:20',
            'observaciones' => 'nullable|max:500',
            'productos' => 'required|array|min:1',
            'productos.*.id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
            'productos.*.precio' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->productos as $item) {
                $producto = Producto::find($item['id']);
                if ($producto->stock_actual < $item['cantidad']) {
                    throw new \Exception(
                        'Stock insuficiente para: ' . $producto->nombre .
                        '. Disponible: ' . $producto->stock_actual
                    );
                }
            }

            $total = collect($request->productos)->sum(fn($i) => $i['cantidad'] * $i['precio']);

            $salida = Salida::create([
                'fecha' => $request->fecha,
                'cliente_nombre' => $request->cliente_nombre,
                'cliente_documento' => $request->cliente_documento,
                'observaciones' => $request->observaciones,
                'total' => $total,
                'user_id' => auth()->id(),
            ]);

            foreach ($request->productos as $item) {
                $producto = Producto::find($item['id']);
                $stockAntes = $producto->stock_actual;

                $salida->productos()->attach($item['id'], [
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio'],
                ]);

                $producto->decrement('stock_actual', $item['cantidad']);

                Movimiento::create([
                    'producto_id' => $producto->id,
                    'tipo' => 'salida',
                    'cantidad' => $item['cantidad'],
                    'stock_antes' => $stockAntes,
                    'stock_despues' => $stockAntes - $item['cantidad'],
                    'referencia_tipo' => 'salida',
                    'referencia_id' => $salida->id,
                    'user_id' => auth()->id(),
                ]);
            }
        });

        return redirect()->route('salidas.index')
                         ->with('success', 'Salida registrada y stock actualizado.');
    }

    public function show(Salida $salida)
    {
        $salida->load('user', 'productos');
        return view('salidas.show', compact('salida'));
    }
}
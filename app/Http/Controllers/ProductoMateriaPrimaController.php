<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class ProductoMateriaPrimaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index() {
        $productos = \App\Models\Producto::all();
        return view("productos/index")
                        ->with(["productos" => $productos]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function createWithProduct($id) {
        $producto = \App\Models\Producto::findOrFail($id);
        $materiasPrima = \App\Models\MateriaPrima::all();
        return view("productos-materiaprima/create")
                        ->with(["producto" => $producto,
                            "materiasPrima" => $materiasPrima]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request) {
        $materiaPrima = \App\Models\MateriaPrima::findOrFail($request->input("materiaPrima"));
        $precio = (intval($request->input("cantidad")) * $materiaPrima->precio_unitario);
        $idProducto = intval($request->input("idProducto"));

        \App\Models\ProductoMateriaPrima::create([
            "materias_primas_id" => $materiaPrima->id,
            "cantidad" => intval($request->input("cantidad")),
            "precio" => $precio,
            "productos_id" => $idProducto
            
        ]);

        return redirect("productos-materiaprima/$idProducto");
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   public function show($id) {
        $producto = \App\Models\Producto::findOrFail($id);
        $materiasPrimasAsociadas = DB::table("productos_materia_prima as pmp")
                        ->join("materias_primas as mp", function ($join) {
                            $join->on("pmp.materias_primas_id", "=", "mp.id");
                        })
                        ->select("pmp.id", "pmp.materias_primas_id", "mp.precio_unitario",
                                "pmp.precio", "pmp.productos_id", "mp.nombre", "pmp.cantidad")
                        ->where("productos_id", $id)->get();

        return view("productos-materiaprima/show")
                        ->with(["materiaPrima" => $materiasPrimasAsociadas,
                            "producto" => $producto]);
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id) {
        $productoMateriaPrima = \App\Models\ProductoMateriaPrima::findOrFail($id);
        $producto = \App\Models\Producto::findOrFail($productoMateriaPrima->productos_id);
        $materiaPrima = \App\Models\MateriaPrima::findOrFail($productoMateriaPrima->materias_primas_id);
        return view("productos-materiaprima/edit")
                        ->with(["productoMateriaPrima" => $productoMateriaPrima,
                            "producto" => $producto,
                            "materiaPrima" => $materiaPrima]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id) {
        $productoMateriaPrima = \App\Models\ProductoMateriaPrima::findOrFail($id);
        $materiaPrima = \App\Models\MateriaPrima::findOrFail($productoMateriaPrima->materias_primas_id);
        $precio = (intval($request->input("cantidad")) * $materiaPrima->precio_unitario);
        
        $productoMateriaPrima->cantidad = intval($request->input("cantidad"));
        $productoMateriaPrima->precio = $precio;
        $productoMateriaPrima->save();

        return redirect()->route("productos-materiaprima.show", ["productos_materiaprima" => $productoMateriaPrima->materias_primas_id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id) {
        $productoMateriaPrima = \App\Models\ProductoMateriaPrima::findOrFail($id);
        $idProducto = $productoMateriaPrima->productos_id;
        $productoMateriaPrima->delete();
        return redirect()->route("productos-materiaprima.show", ["productos_materiaprima" => $idProducto]);
    }
}

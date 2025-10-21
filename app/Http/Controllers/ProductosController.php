<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $productos = \App\Models\Producto::all();
        return view("productos/index")
                        ->with(["productos" => $productos]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view("productos/create");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        \App\Models\Producto::create([
            "nombre" => $request->input("nombre"),
            "precio" => $request->input("precio")
        ]);

        return redirect("productos");
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $productos = \App\Models\Producto::findOrFail($id);
        return view("productos/show")
                        ->with(["productos" => $productos]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $productos = \App\Models\Producto::findOrFail($id);
        return view("productos/edit")
                        ->with(["productos" => $productos]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $productos = \App\Models\Producto::findOrFail($id);
        $productos->nombre = $request->input("nombre");
        $productos->precio = $request->input("precio");
        $productos->save();
        
        return redirect("productos");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $productos = \App\Models\Producto::findOrFail($id);
        $productos->delete();
        return redirect("productos");
    }
}

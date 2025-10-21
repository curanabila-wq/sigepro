@extends("layout")

@section("title", "Edición de Productos")

@section("contenido")
<h1>Edici&oacute;n de Productos</h1>
<form method="post" action="<?php echo route('productos.update', ['producto' => $producto->id]); ?>">
    @csrf
    @method("put")
    <div class="mb-3">
        <label for="nombre" class="form-label">Producto:</label><br/>
        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre del Producto" value="<?php echo old('nombre') !== null ? old('nombre') : $producto->nombre; ?>"/><br/>
    </div>

    <div class="mb-3">
        <label for="precio" class="form-label">Precio:</label><br/>
        <input type="number" class="form-control" id="precio" name="precio" placeholder="Precio" min="10" max="200000" value="<?php echo old('precio') !== null ? old('precio') : $producto->precio; ?>"/><br/>
    </div>
    
    <div class="mb-3">
        <input type="submit" class="btn btn-primary" value="Actualizar Producto"/>
    </div>

    
</form>
@endsection


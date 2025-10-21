@extends("layout")
@section("title", "Alta de Productos")
@section("contenido")
<h1>Alta de Productos</h1>
<form method="post" action="<{{route('productos.store')}}">
    @csrf
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre:</label>
        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre del Producto" value=""/>
    </div>
    <div class="mb-3">
        <label for="precio" class="form-label">Precio:</label>
        <input type="number" class="form-control" id="precio" name="precio" placeholder="Precio" value="" min="10" max="200000"/>
    </div>
    <div class="mb-3">
        <input type="submit" class="btn btn-primary" value="Agregar Producto"/>
    </div>



    
</form>
@endsection



<html lang="es">
    <head>
        <title>Edición de materias primas</title>
    </head>
    <body>
        <h1>Edici&oacute;n de Materias Primas</h1>
        <form method="post" action="<?php echo route('materias-primas.update', ['materias_prima' => $materiaprima->id]);?>">
            @csrf
            @method("put")
            <label for="nombre">Nombre del Producto:</label><br/>
            <input type="text" id="nombre" name="nombre" placeholder="Nombre del Producto" value="<?php echo old('nombre') !== null ? old('nombre') : $materiaprima->nombre; ?>"/><br/>
            <label for="precio">Precio:</label><br/>
            <input type="number" id="precio" name="precio" placeholder="Precio" min="10" max="200000" value="<?php echo old('precio') !== null ? old('precio') : $materiaprima->precio_total;?>"/><br/>
            <label for="precioUnitario">Precio Unitario:</label><br/>
            <input type="number" id="precioUnitario" name="precioUnitario" placeholder="Precio Unitario" min="10" max="200000" value="<?php echo old('precioUnitario') != null ? old('precioUnitario') : $materiaprima->precio_unitario;?>"/><br/>
            
            <input type="submit" value="Actualizar Materia Prima"/>
        </form>
    </body>
</html>


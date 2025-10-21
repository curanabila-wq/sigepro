<html lang="es">
    <head>
        <title>Edición de Asociación</title>
    </head>
    <body>
        <h1>Edici&oacute;n de Asociación de Materias Primas</h1>
        <h2><?php echo $producto->nombre;?></h2>
        <form method="post" action="<?php echo route('productos-materiaprima.update', ['productos_materiaprima' => $productoMateriaPrima->id]);?>">
            @csrf
            @method("put")
            <label for="nombre">Materia prima:</label><br/>
            <input type="text" id="nombre" name="nombre" value="<?php echo $materiaPrima->nombre; ?>" readonly="readonly"/><br/>
            <label for="cantidad">Cantidad:</label><br/>
            <input type="number" id="cantidad" name="cantidad" placeholder="Cantidad" min="1" max="200000" value="<?php echo old('cantidad') !== null ? old('cantidad') : $productoMateriaPrima->cantidad;?>"/><br/>
            
            <input type="submit" value="Actualizar Asociación"/>
        </form>
    </body>
</html>

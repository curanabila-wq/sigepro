<html lang="es">
    <head>
        <title>Edición de Asociación</title>
    </head>
    <body>
        <h1>Edici&oacute;n de Asociación de Manos de Obra</h1>
        <h2><?php echo $producto->nombre;?></h2>
        <form method="post" action="<?php echo route('productos-manoobra.update', ['productos_manoobra' => $productoManoObra->id]);?>">
            @csrf
            @method("put")
            <label for="nombre">Mano de Obra:</label><br/>
            <input type="text" id="nombre" name="nombre" value="<?php echo $manoObra->nombre; ?>" readonly="readonly"/><br/>
            <label for="minutos">Minutos:</label><br/>
            <input type="number" id="minutos" name="minutos" placeholder="Minutos" min="10" max="200000" value="<?php echo old('minutos') !== null ? old('minutos') : $productoManoObra->minutos;?>"/><br/>
            
            <input type="submit" value="Actualizar Asociación"/>
        </form>
    </body>
</html>


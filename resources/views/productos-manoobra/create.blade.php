<html lang="es">
    <head>
        <title>Asociación de Manos de Obra a Producto</title>
    </head>
    <body>
        <h1>Asociación de Manos de Obra a Producto</h1>
        <h2><?php echo $producto->nombre; ?></h2>
        <form method="post" action="<?php echo route('productos-manoobra.store'); ?>">
            @csrf
            <label for="manoObra">Mano de Obra:</label><br/>
            <select id="manoObra" name="manoObra">
                <option value="0">Seleccione una mano de obra</option>
                <?php
                for ($i = 0; $i < count($manosObra); $i++) {
                    ?>
                    <option value="<?php echo $manosObra[$i]->id;?>"><?php echo $manosObra[$i]->nombre; ?></option>
                    <?php
                }
                ?>
            </select>
            <label for="precio">Minutos:</label><br/>
            <input type="number" id="minutos" name="minutos" placeholder="Minutos" value="" min="10" max="200000"/><br/>

            <input type="hidden" id="idProducto" name="idProducto" value="<?php echo $producto->id;?>"/>
            <input type="submit" value="Asociar Mano de Obra"/>
        </form>
    </body>
</html>


<html lang="es">
    <head>
        <title>Asociación de Manos de Obra a Materias Prima</title>
    </head>
    <body>
        <h1>Asociación de Manos de Obra a Materia Prima</h1>
        <h2><?php echo $producto->nombre; ?></h2>
        <form method="post" action="<?php echo route('productos-materiaprima.store'); ?>">
            @csrf
            <label for="materiaPrima">Materia prima:</label><br/>
            <select id="materiaPrima" name="materiaPrima">
                <option value="0">Seleccione una materia prima</option>
                <?php
                for ($i = 0; $i < count($materiasPrima); $i++) {
                    ?>
                    <option value="<?php echo $materiasPrima[$i]->id;?>"><?php echo $materiasPrima[$i]->nombre; ?></option>
                    <?php
                }
                ?>
            </select>
            <label for="precio">Cantidad</label><br/>
            <input type="number" id="cantidad" name="cantidad" placeholder="Cantidad" value="" min="1" max="200000"/><br/>

            <input type="hidden" id="idProducto" name="idProducto" value="<?php echo $producto->id;?>"/>
            <input type="submit" value="Asociar Materias Primas"/>
        </form>
    </body>
</html>
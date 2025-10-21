<html lang="es">
    <head>
        <title>Materias Primas</title>
    </head>
    <body>
        <h1>Materias Primas</h1>
        
        <form method="get" action="<?php echo route('materias-primas.create');?>">
            @csrf
            <input type="submit" value="Agregar Materia Prima"/>
        </form>        
        <br/>
        <?php if (count($materiasPrimas) > 0) { ?>
            <table>
                <thead>
                    <tr>
                        <th>Materia Prima</th>
                        <th>Precio</th>
                        <th>Precio Unitario</th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < count($materiasPrimas); $i++) { ?>
                        <tr>
                            <td><?php echo $materiasPrimas[$i]->nombre; ?></td>
                            <td><?php echo $materiasPrimas[$i]->precio_total; ?></td>
                            <td><?php echo $materiasPrimas[$i]->precio_unitario; ?></td>
                            <td>
                                <a href="<?php echo route('materias-primas.show', 
                                    ['materias_prima' => $materiasPrimas[$i]->id]); ?>" style="display: block;">Ver</a></td>
                            <td>
                                <a href="<?php echo route('materias-primas.edit', 
                                    ['materias_prima' => $materiasPrimas[$i]->id]); ?>" style="display: block;">Editar</a></td>
                            <td>
                                <form method="post" action="<?php echo route('materias-primas.destroy', 
                                    ['materias_prima' => $materiasPrimas[$i]->id]); ?>">                                    
                                    @csrf
                                    @method("delete")
                                    <input type="submit" value="Eliminar" onclick="return confirm('Confirme que desea eliminar.')"/>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p>No hay materias primas disponibles.</p>
        <?php } ?>
    </body>
</html>

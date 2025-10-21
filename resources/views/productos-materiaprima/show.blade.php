<html lang="es">
    <head>
        <title>Materias Primas Asociadas al Producto</title>
    </head>
    <body>
        <h1>Materias Primas Asociadas al Producto</h1>
        <h2><?php echo $producto->nombre;?></h2>
        
        <form method="get" action="<?php echo route('productos-materiaprima.createWithProduct', 
                ["productos_materiaprima" => $producto->id]);?>">
            @csrf
            <input type="submit" value="Asociar Materia Prima"/>
        </form>        
        <br/>
        <?php if (count($materiaPrima) > 0) { ?>
            <table>
                <thead>
                    <tr>
                        <th>Materia Prima</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < count($materiaPrima); $i++) { ?>
                        <tr>
                            <td><?php echo $materiaPrima[$i]->nombre; ?></td>
                            <td><?php echo $materiaPrima[$i]->cantidad; ?></td>
                            <td><?php echo $materiaPrima[$i]->precio; ?></td>
                            <td>
                                <a href="<?php echo route('productos-materiaprima.edit', 
                                    ['productos_materiaprima' => $materiaPrima[$i]->id]); ?>" style="display: block;">Editar</a>
                            </td>
                            <td>
                                <form method="post" action="<?php echo route('productos-materiaprima.destroy', 
                                    ['productos_materiaprima' => $materiaPrima[$i]->id]); ?>">                                    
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
            <p>No hay materias primas asociadas al producto.</p>
        <?php } ?>
    </body>
</html>


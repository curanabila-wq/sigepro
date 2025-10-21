<html lang="es">
    <head>
        <title>Manos de Obra Asociadas al Producto</title>
    </head>
    <body>
        <h1>Manos de Obra Asociadas al Producto</h1>
        <h2><?php echo $producto->nombre;?></h2>
        
        <form method="get" action="<?php echo route('productos-manoobra.createWithProduct', 
                ["productos_manoobra" => $producto->id]);?>">
            @csrf
            <input type="submit" value="Asociar Mano de Obra"/>
        </form>        
        <br/>
        <?php if (count($manosObra) > 0) { ?>
            <table>
                <thead>
                    <tr>
                        <th>Mano de Obra</th>
                        <th>Minutos</th>
                        <th>Precio</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < count($manosObra); $i++) { ?>
                        <tr>
                            <td><?php echo $manosObra[$i]->nombre; ?></td>
                            <td><?php echo $manosObra[$i]->minutos; ?></td>
                            <td><?php echo $manosObra[$i]->precio; ?></td>
                            <td>
                                <a href="<?php echo route('productos-manoobra.edit', 
                                    ['productos_manoobra' => $manosObra[$i]->id]); ?>" style="display: block;">Editar</a>
                            </td>
                            <td>
                                <form method="post" action="<?php echo route('productos-manoobra.destroy', 
                                    ['productos_manoobra' => $manosObra[$i]->id]); ?>">                                    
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
            <p>No hay manos de obra asociadas al producto.</p>
        <?php } ?>
    </body>
</html>


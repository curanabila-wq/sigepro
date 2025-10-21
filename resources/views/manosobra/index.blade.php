<html lang="es">
    <head>
        <title>Manos de Obra</title>
        @vite([
        'resources/sass/app.scss',
        'resources/js/app.js'
        ])
    </head>
    <body>

        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Navbar</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Link</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Dropdown
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Action</a></li>
                                <li><a class="dropdown-item" href="#">Another action</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#">Something else here</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link disabled" aria-disabled="true">Disabled</a>
                        </li>
                    </ul>
                    <form class="d-flex" role="search">
                        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
                        <button class="btn btn-outline-success" type="submit">Search</button>
                    </form>
                </div>
            </div>
        </nav>

        <h1>Manos de Obra 1</h1>

        <form method="get" action="<?php echo route('manos-obra.create'); ?>">
            @csrf
            <input type="submit" value="Agregar Mano de Obra"/>
        </form>        
        <br/>
        <?php if (count($manosobra) > 0) { ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Mano de Obra</th>
                        <th scope="col">Precio por Hora</th>
                        <th scope="col"></th>
                        <th scope="col"></th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < count($manosobra); $i++) { ?>
                        <tr scope="row">
                            <td><?php echo $manosobra[$i]->nombre; ?></td>
                            <td><?php echo $manosobra[$i]->precio_hora; ?></td>
                            <td>
                                <a href="<?php echo route('manos-obra.show',
                        ['manos_obra' => $manosobra[$i]->id]);
                        ?>" style="display: block;">Ver</a></td>
                            <td>
                                <a href="<?php echo route('manos-obra.edit',
                                   ['manos_obra' => $manosobra[$i]->id]);
                           ?>" style="display: block;">Editar</a></td>
                            <td>
                                <form method="post" action="<?php echo route('manos-obra.destroy',
                                   ['manos_obra' => $manosobra[$i]->id]);
                           ?>">                                    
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
            <p>No hay manos de obra disponibles.</p>
<?php } ?>
    </body>
</html>


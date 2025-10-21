@extends("layout")

@section("title", "Productos")

@section("contenido")
<h1>Productos</h1>

<form method="get" action="{{route('productos.create')}}">
    @csrf
    <input type="submit" value="Agregar Producto"/>
</form>        
<br/>
@if (count($productos) > 0)
<table class="table table-striped">
    <thead>
        <tr>
            <th>Producto</th>
            <th>Precio</th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @for($i = 0; $i < count($productos); $i++)
        <tr>
            <td>{{$productos[$i]->nombre}}</td>
            <td>{{$productos[$i]->precio}}</td>
            <td>
                <a href="{{route('productos.show',
                        ['producto' => $productos[$i]->id]);
                   }}" style="display: block;">Ver</a></td>
            <td>
                <a href="{{ route('productos.edit',
                        ['producto' => $productos[$i]->id]);
                   }}" style="display: block;">Editar</a></td>
            <td>
                <form method="post" action="{{ route('productos.destroy',
                        ['producto' => $productos[$i]->id]);
                      }}">                                    
                    @csrf
                    @method("delete")
                    <input type="submit" value="Eliminar" onclick="return confirm('Confirme que desea eliminar.')"/>
                </form>
            </td>
            <td>
                <a href="{{ route('productos-manoobra.show',
                        ['productos_manoobra' => $productos[$i]->id]);
                   }}" style="display: block;">Manos de Obra Asociadas</a></td>
            </td>
            <td>
                <a href="<?php echo route('productos-materiaprima.show', 
                        ['productos_materiaprima' => $productos[$i]->id]); 
                   ?>" style="display: block;">Materias Primas Asociadas</a></td>
            </td>
        </tr>
        @endfor
    </tbody>
</table>
@else
<p>No hay productos disponibles.</p>
@endif
@endsection
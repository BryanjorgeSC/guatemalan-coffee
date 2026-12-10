@extends('layouts.cafe')

@section('content') 

<div class="card">
    <h2>Lista de Productos</h2>

    <a href="{{ route('productos.create') }}" class="btn btn-primary">
        Nuevo Producto
    </a>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($productos as $producto)
            <tr>
                <td>{{ $producto->id }}</td>
                <td>{{ $producto->nombre }}</td>
                <td>{{ $producto->descripcion }}</td>
                <td>Q {{ number_format($producto->precio, 2) }}</td>
                <td>{{ $producto->stock }}</td>

                <td>
                    <a href="{{ route('productos.show', $producto) }}"
                        class="btn btn-info">Ver</a>
                @auth
                    @if(auth()->user()->role === 'admin')

                    <a href="{{ route('productos.edit', $producto) }}"
                        class="btn btn-warning">Editar</a>

                    <form action="{{ route('productos.destroy', $producto) }}"
                        method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="btn btn-danger"
                            onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                            Eliminar
                        </button>
                    </form>
                    @endif
                @endauth
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="6">No hay productos registrados.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">
        {{ $productos->links() }}</div>
</div>

@endsection
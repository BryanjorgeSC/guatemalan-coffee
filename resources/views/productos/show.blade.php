@extends('layouts.cafe')
@section('content')
<div class="card">
    <h2>detalle del producto</h2>
    <p><strong>Id:</strong>{{$producto->id}}</p>
    <p><strong>Nombre:</strong>{{$producto->nombre}}</p>
    <p><strong>Descripción:</strong>{{$producto->descripcion ?? 'Sin descripción'}}</p>
    <p><strong>Precio:</strong>Q {{$producto->precio}}</p>
    <p><strong>Stock:</strong>{{$producto->stock}}</p> 
    @auth
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('productos.edit', $producto) }}" class="btn">Editar</a>
        @endif
    @endauth
    <a href="{{ route('productos.index') }}" class="btn">Volver</a>
</div>
@endsection
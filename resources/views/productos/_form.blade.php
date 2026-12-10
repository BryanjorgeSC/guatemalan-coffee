<div class="formulario-producto">

    <form action="{{ isset($producto->id) ? route('productos.update', $producto) : route('productos.store') }}" method="POST">

        @csrf

        @if(isset($producto->id))
        @method('PUT')
        @endif

        <div class="form-group">
            <label for="nombre">Nombre del producto</label>
            <input type="text" name="nombre" id="nombre"
                class="form-control"
                value="{{ old('nombre', $producto->nombre ?? '') }}"
                required maxlength="50">

            @error('nombre')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="descripcion">Descripción</label>
            <textarea name="descripcion" id="descripcion"
                class="form-control"
                rows="4">{{ old('descripcion', $producto->descripcion ?? '') }}</textarea>

            @error('descripcion')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="precio">Precio (Q)</label>
            <input type="number" name="precio" id="precio"
                class="form-control"
                value="{{ old('precio', $producto->precio ?? '') }}"
                step="0.01" min="0" required>

            @error('precio')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="stock">Stock disponible</label>
            <input type="number" name="stock" id="stock"
                class="form-control"
                value="{{ old('stock', $producto->stock ?? 0) }}"
                min="0" required>

            @error('stock')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            {{ isset($producto->id) ? 'Actualizar producto' : 'Guardar producto' }}
        </button>

        <a href="{{ route('productos.index') }}" class="btn btn-secondary">
            Cancelar
        </a>

    </form>

</div>
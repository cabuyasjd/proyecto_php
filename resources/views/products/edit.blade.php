@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Tarjeta de formulario -->
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        ✏️ Editar Producto: <strong>{{ $product->name }}</strong>
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Mostrar errores de validación -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>⚠️ Error en la validación:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Información del producto -->
                    <div class="alert alert-secondary">
                        <strong>📦 ID del Producto:</strong> {{ $product->id }}
                    </div>

                    <!-- Formulario de edición -->
                    <form action="{{ route('products.update', $product->id) }}" method="POST" class="needs-validation">
                        @csrf
                        @method('PUT')

                        <!-- Campo: Nombre del Producto -->
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Nombre del Producto <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('name') is-invalid @enderror" 
                                id="name" 
                                name="name" 
                                placeholder="Ej: Laptop Dell XPS 13"
                                value="{{ old('name', $product->name) }}"
                                maxlength="100"
                                required>
                            <small class="form-text text-muted d-block mt-2">
                                💡 Máximo 100 caracteres. Solo letras, números, espacios y guiones.
                            </small>
                            @error('name')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <!-- Campo: Cantidad -->
                        <div class="mb-3">
                            <label for="quantity" class="form-label">
                                Cantidad <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="number" 
                                class="form-control @error('quantity') is-invalid @enderror" 
                                id="quantity" 
                                name="quantity" 
                                placeholder="Ej: 50"
                                value="{{ old('quantity', $product->quantity) }}"
                                min="1"
                                max="999999"
                                required>
                            <small class="form-text text-muted d-block mt-2">
                                💡 Debe ser un número entre 1 y 999999 unidades.
                            </small>
                            @error('quantity')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <!-- Campo: Categoría -->
                        <div class="mb-3">
                            <label for="category" class="form-label">
                                Categoría <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('category') is-invalid @enderror" 
                                id="category" 
                                name="category" 
                                placeholder="Ej: Electrónica"
                                value="{{ old('category', $product->category) }}"
                                maxlength="50"
                                required>
                            <small class="form-text text-muted d-block mt-2">
                                💡 Máximo 50 caracteres. Solo letras, números y espacios.
                            </small>
                            @error('category')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <!-- Botones de acción -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                                ← Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                ✓ Actualizar Producto
                            </button>
                        </div>
                    </form>

                    <!-- Información de cambios -->
                    <div class="alert alert-info mt-4" role="alert">
                        <strong>ℹ️ Información importante:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Actualizado por última vez: {{ $product->updated_at->format('d/m/Y H:i:s') }}</li>
                            <li>Los campos marcados con <span class="text-danger">*</span> son obligatorios.</li>
                            <li>Si hay errores, se mostrarán en la parte superior.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Listado de Productos')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <!-- Tarjeta principal -->
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="mb-0">
                                📋 Listado de Productos
                            </h4>
                        </div>
                        <div class="col-md-4 text-end">
                            <a href="{{ route('products.create') }}" class="btn btn-success btn-sm">
                                ➕ Nuevo Producto
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Mensaje de éxito -->
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>✓ Éxito:</strong> {{ $message }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Verificar si hay productos -->
                    @if (count($products) > 0)
                        <!-- Tabla de productos -->
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 10%;">
                                            ID
                                        </th>
                                        <th style="width: 30%;">
                                            Nombre del Producto
                                        </th>
                                        <th style="width: 20%;">
                                            Categoría
                                        </th>
                                        <th style="width: 15%;">
                                            Cantidad
                                        </th>
                                        <th style="width: 25%;">
                                            Acciones
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($products as $product)
                                        <tr>
                                            <td>
                                                <span class="badge bg-primary">
                                                    {{ $product->id }}
                                                </span>
                                            </td>
                                            <td>
                                                <strong>{{ $product->name }}</strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">
                                                    {{ $product->category }}
                                                </span>
                                            </td>
                                            <td>
                                                @if ($product->quantity > 10)
                                                    <span class="badge bg-success">
                                                        {{ $product->quantity }} unidades
                                                    </span>
                                                @elseif ($product->quantity > 5)
                                                    <span class="badge bg-warning">
                                                        {{ $product->quantity }} unidades
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger">
                                                        {{ $product->quantity }} unidades
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group-action">
                                                    <!-- Botón Editar -->
                                                    <a href="{{ route('products.edit', $product->id) }}" 
                                                       class="btn btn-primary btn-sm" 
                                                       title="Editar producto">
                                                        ✏️ Editar
                                                    </a>

                                                    <!-- Botón Eliminar -->
                                                    <form action="{{ route('products.destroy', $product->id) }}" 
                                                          method="POST" 
                                                          style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="btn btn-danger btn-sm" 
                                                                onclick="return confirm('¿Estás seguro de que deseas eliminar este producto?')"
                                                                title="Eliminar producto">
                                                            🗑️ Eliminar
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Estadísticas -->
                        <div class="row mt-4">
                            <div class="col-md-4">
                                <div class="alert alert-info">
                                    <strong>Total de Productos:</strong> {{ count($products) }}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="alert alert-warning">
                                    <strong>Stock Total:</strong> {{ $products->sum('quantity') }} unidades
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="alert alert-secondary">
                                    <strong>Promedio de Stock:</strong> {{ round($products->avg('quantity'), 2) }} unidades
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Estado vacío -->
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                📭
                            </div>
                            <h5>No hay productos registrados</h5>
                            <p>Comienza creando tu primer producto.</p>
                            <a href="{{ route('products.create') }}" class="btn btn-primary mt-3">
                                ➕ Crear Primer Producto
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

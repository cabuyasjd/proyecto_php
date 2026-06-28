<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Gestión de Productos')</title>

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        
        <style>
            :root {
                --primary-color: #2c3e50;
                --success-color: #27ae60;
                --danger-color: #e74c3c;
                --warning-color: #f39c12;
                --info-color: #3498db;
            }

            body {
                background-color: #ecf0f1;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                min-height: 100vh;
            }

            .navbar {
                background-color: var(--primary-color) !important;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            }

            .navbar-brand {
                font-weight: bold;
                font-size: 1.5rem;
            }

            .container-main {
                margin-top: 30px;
                margin-bottom: 30px;
            }

            .card {
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                border: none;
                margin-bottom: 20px;
            }

            .card-header {
                background-color: var(--primary-color);
                color: white;
                border-bottom: 3px solid var(--primary-color);
            }

            .btn-primary {
                background-color: var(--primary-color);
                border-color: var(--primary-color);
            }

            .btn-primary:hover {
                background-color: #34495e;
                border-color: #34495e;
            }

            .btn-success {
                background-color: var(--success-color);
                border-color: var(--success-color);
            }

            .btn-danger {
                background-color: var(--danger-color);
                border-color: var(--danger-color);
            }

            .table {
                background-color: white;
            }

            .table thead {
                background-color: var(--primary-color);
                color: white;
            }

            .table tbody tr:hover {
                background-color: #f5f5f5;
            }

            .alert {
                border-radius: 5px;
            }

            .form-label {
                font-weight: 600;
                color: var(--primary-color);
                margin-top: 15px;
            }

            .form-control {
                border-radius: 5px;
                border: 1px solid #ddd;
            }

            .form-control:focus {
                border-color: var(--primary-color);
                box-shadow: 0 0 0 0.2rem rgba(44, 62, 80, 0.25);
            }

            .invalid-feedback {
                display: block;
                color: var(--danger-color);
                font-size: 0.875rem;
                margin-top: 0.25rem;
            }

            .btn-group-action {
                display: flex;
                gap: 5px;
            }

            .empty-state {
                text-align: center;
                padding: 60px 20px;
                color: #7f8c8d;
            }

            .empty-state-icon {
                font-size: 4rem;
                margin-bottom: 20px;
            }

            footer {
                background-color: var(--primary-color);
                color: white;
                text-align: center;
                padding: 20px;
                margin-top: 40px;
            }
        </style>
    </head>
    <body>
        <!-- Navegación -->
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ route('products.index') }}">
                    📦 Gestión de Productos
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('products.index') }}">
                                📋 Listado
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('products.create') }}">
                                ➕ Nuevo Producto
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Contenido principal -->
        <div class="container container-main">
            @yield('content')
        </div>

        <!-- Pie de página -->
        <footer>
            <p>&copy; 2026 Sistema de Gestión de Productos - Desarrollado con Laravel y MySQL</p>
        </footer>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>

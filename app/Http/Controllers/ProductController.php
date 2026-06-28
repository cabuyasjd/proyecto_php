<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * ProductController
 * 
 * Controlador para gestionar las operaciones CRUD de productos.
 * Sigue el estándar PSR-12 de codificación.
 * 
 * Operaciones:
 * - index: Listar todos los productos
 * - create: Mostrar formulario de creación
 * - store: Guardar nuevo producto
 * - edit: Mostrar formulario de edición
 * - update: Actualizar producto
 * - destroy: Eliminar producto
 */
class ProductController extends Controller
{
    /**
     * Muestra el listado de todos los productos.
     *
     * @return View
     */
    public function index(): View
    {
        // Obtiene todos los productos ordenados por ID descendente
        $products = Product::orderBy('id', 'desc')->get();

        // Retorna la vista con los productos
        return view('products.index', compact('products'));
    }

    /**
     * Muestra el formulario para crear un nuevo producto.
     *
     * @return View
     */
    public function create(): View
    {
        // Retorna la vista del formulario de creación
        return view('products.create');
    }

    /**
     * Guarda un nuevo producto en la base de datos.
     *
     * @param Request $request - Datos del formulario
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        // Valida los datos del formulario
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-zA-Z0-9\s\-\_\.áéíóúñ]+$/i',
            ],
            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:999999',
            ],
            'category' => [
                'required',
                'string',
                'max:50',
                'regex:/^[a-zA-Z0-9\s\-áéíóúñ]+$/i',
            ],
        ], [
            'name.required' => 'El nombre del producto es obligatorio.',
            'name.max' => 'El nombre no puede exceder 100 caracteres.',
            'name.regex' => 'El nombre solo puede contener letras, números, espacios y guiones.',
            'quantity.required' => 'La cantidad es obligatoria.',
            'quantity.integer' => 'La cantidad debe ser un número entero.',
            'quantity.min' => 'La cantidad debe ser mayor a 0.',
            'quantity.max' => 'La cantidad no puede exceder 999999 unidades.',
            'category.required' => 'La categoría es obligatoria.',
            'category.max' => 'La categoría no puede exceder 50 caracteres.',
            'category.regex' => 'La categoría solo puede contener letras, números y espacios.',
        ]);

        // Crea el nuevo producto
        Product::create($validated);

        // Redirige al listado con mensaje de éxito
        return redirect()->route('products.index')
                        ->with('success', 'Producto creado exitosamente.');
    }

    /**
     * Muestra el formulario para editar un producto.
     *
     * @param Product $product - Producto a editar
     * @return View
     */
    public function edit(Product $product): View
    {
        // Retorna la vista del formulario de edición con el producto
        return view('products.edit', compact('product'));
    }

    /**
     * Actualiza un producto en la base de datos.
     *
     * @param Request $request - Datos del formulario
     * @param Product $product - Producto a actualizar
     * @return RedirectResponse
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        // Valida los datos del formulario
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-zA-Z0-9\s\-\_\.áéíóúñ]+$/i',
            ],
            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:999999',
            ],
            'category' => [
                'required',
                'string',
                'max:50',
                'regex:/^[a-zA-Z0-9\s\-áéíóúñ]+$/i',
            ],
        ], [
            'name.required' => 'El nombre del producto es obligatorio.',
            'name.max' => 'El nombre no puede exceder 100 caracteres.',
            'name.regex' => 'El nombre solo puede contener letras, números, espacios y guiones.',
            'quantity.required' => 'La cantidad es obligatoria.',
            'quantity.integer' => 'La cantidad debe ser un número entero.',
            'quantity.min' => 'La cantidad debe ser mayor a 0.',
            'quantity.max' => 'La cantidad no puede exceder 999999 unidades.',
            'category.required' => 'La categoría es obligatoria.',
            'category.max' => 'La categoría no puede exceder 50 caracteres.',
            'category.regex' => 'La categoría solo puede contener letras, números y espacios.',
        ]);

        // Actualiza el producto
        $product->update($validated);

        // Redirige al listado con mensaje de éxito
        return redirect()->route('products.index')
                        ->with('success', 'Producto actualizado exitosamente.');
    }

    /**
     * Elimina un producto de la base de datos.
     *
     * @param Product $product - Producto a eliminar
     * @return RedirectResponse
     */
    public function destroy(Product $product): RedirectResponse
    {
        // Almacena el nombre del producto para el mensaje
        $productName = $product->name;

        // Elimina el producto
        $product->delete();

        // Redirige al listado con mensaje de éxito
        return redirect()->route('products.index')
                        ->with('success', "Producto '{$productName}' eliminado exitosamente.");
    }
}

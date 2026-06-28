<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Product
 * 
 * Representa un producto en la base de datos.
 * Contiene los atributos: name, quantity, category.
 * 
 * @property int $id - Identificador único del producto
 * @property string $name - Nombre del producto
 * @property int $quantity - Cantidad disponible
 * @property string $category - Categoría del producto
 */
class Product extends Model
{
    /**
     * Los atributos que se pueden asignar de forma masiva.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'quantity',
        'category',
    ];

    /**
     * Los atributos que deberían estar ocultos al serializar.
     *
     * @var array<int, string>
     */
    protected $hidden = [];

    /**
     * Los atributos que deberían ser convertidos.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'quantity' => 'integer',
    ];
}

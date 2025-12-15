<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Producto extends Model
{
    use HasFactory;

    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'name',
        'price',
        'stock',
        'category_id',
    ];

    public function category()
    {
        return $this->belongsTo(Categoria::class, 'category_id');
    }

    // Tu relación está PERFECTA aquí
    public function proveedores()
    {
        return $this->belongsToMany(
            Proveedor::class,
            'producto_proveedor',
            'product_id',
            'provider_id'
        );
    }
}
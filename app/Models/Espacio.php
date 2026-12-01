<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Espacio extends Model
{
    use HasFactory;

    protected $table = 'espacios';

    protected $fillable = [
        'nombre',
        'tipo',
        'ubicacion',
        'precio_hora',
        'capacidad',
        'descripcion',
        'disponible',
    ];

    /**
     * Define las conversiones de tipo para los atributos del modelo.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'disponible' => 'boolean',
            'precio_hora' => 'decimal:2',
            'capacidad' => 'integer',
        ];
    }

    /**
     * Obtiene todas las reservas asociadas a este espacio de trabajo.
     *
     * @return HasMany
     */
    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class, 'espacio_id');
    }
}
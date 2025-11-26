<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contacto extends Model
{
    use HasFactory;

    protected $table = 'contactos';

    protected $fillable = [
        'nombre',
        'email',
        'telefono',
        'direccion',
        'notas',
        'entidad_id',
        'fecha_nacimiento',
        'creado_por',
        'identificacion', // Will be added later
    ];

    public function entidad()
    {
        return $this->belongsTo(Entidad::class);
    }
}

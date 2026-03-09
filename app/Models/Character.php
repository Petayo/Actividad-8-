<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Character extends Model
{
    // Le decimos que use la tabla que ya tienes en Workbench
    protected $table = 'characters';
    public $timestamps = false; // Como tus tablas de Workbench no tienen fechas, esto evita errores
    protected $fillable = ['name', 'real_name', 'gender', 'id_universe'];

    // Relación con el universo
    public function universe()
    {
        return $this->belongsTo(Universe::class, 'id_universe');
    }
}
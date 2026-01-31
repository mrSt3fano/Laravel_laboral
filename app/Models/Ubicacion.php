<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ubicacion extends Model
{
    protected $table = 'ubicacion';

    protected $fillable = [
        'distrito',
        'departamento'
    ];

    //relacion 1:N con usuario
    public function usuarios(): HasMany
    {
        return $this->hasMany(Usuario::class, 'id_ubicacion','id');
    }
}

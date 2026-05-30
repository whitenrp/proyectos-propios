<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class horarios extends Model
{
    use HasFactory;

    public function usuarios()
    {
        return $this->belongsToMany(usuarios::class, 'rc_usuario_horarios', 'horario_id', 'usuario_id');
    }
}

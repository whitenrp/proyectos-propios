<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class usuarios extends Model
{
    use HasFactory;

    public function horarios()
    {
        return $this->belongsToMany(horarios::class, 'rc_usuario_horarios', 'usuario_id', 'horario_id')->withPivot('activo');
    }
}

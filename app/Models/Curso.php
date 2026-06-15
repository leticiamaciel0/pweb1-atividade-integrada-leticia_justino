<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    use HasFactory;

    // Adicione esta linha abaixo para permitir a gravação dos dados:
    protected $fillable = ['titulo', 'descricao', 'carga_horaria'];
}
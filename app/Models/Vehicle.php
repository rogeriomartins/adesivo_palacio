<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    // ISSO AQUI QUE FALTAVA: Libera todos os campos para serem salvos
    protected $guarded = [];
}
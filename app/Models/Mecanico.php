<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mecanico extends Model
{
    protected $fillable = ['nome','registro','especialidade','telefone'];

    // Um mecânico pode ter vários serviços.
    public function servicos(): HasMany
    {
        return $this->hasMany(Servico::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Carro extends Model
{
    protected $fillable = ['placa','marca','modelo','ano','cor','proprietario_nome','proprietario_telefone'];

    // Um carro pode ter vários serviços.
    public function servicos(): HasMany
    {
        return $this->hasMany(Servico::class);
    }
}

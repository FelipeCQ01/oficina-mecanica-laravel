<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Servico extends Model
{
    protected $fillable = ['carro_id','mecanico_id','tipo','descricao','data_inicio','data_fim','status','valor_mao_obra','valor_pecas','desconto'];

    public function carro(): BelongsTo
    {
        return $this->belongsTo(Carro::class);
    }

    public function mecanico(): BelongsTo
    {
        return $this->belongsTo(Mecanico::class);
    }
}

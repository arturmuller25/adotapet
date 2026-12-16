<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    protected $fillable = ['nome', 'especie', 'idade_meses', 'disponivel'];

   public function Adocao(): BelongsTo {
        return $this->belongsTo(Adocao::class);
   }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adocao extends Model
{
    protected $fillable = ['adotante_idade', 'adotante_nome', 'pet_id'];
    public function Pet(): HasMany {
        return $this->hasMany(Pet::class);
    }

    use HasFactory;
}

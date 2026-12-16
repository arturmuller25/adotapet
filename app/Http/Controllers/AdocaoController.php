<?php

namespace App\Http\Controllers;

use App\Models\Adocao;
use Illuminate\Http\Request;

class AdocaoController extends Controller
{
    // mudar isso aí
    public function store(Request $request)
    {
        $dados = $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'adotante_nome' => 'required|string|max:100|min:3',
            'adotante_idade' => 'required|integer|max:120|min:18',
        ]);
    
        Adocao::create($dados);
        return redirect()->route('pets.index');
    }
}

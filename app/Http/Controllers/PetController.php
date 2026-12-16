<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;

class PetController extends Controller
{
    public function index()
    {
        $pets = Pet::latest()->get();
        return view('pets.index', compact('pets'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:100',
            'especie' => 'required|string|max:50',
            'idade_meses' => 'required|integer|min:1',
        ]);

        Pet::create($dados);
        return redirect()->route('pets.index');
    }
}

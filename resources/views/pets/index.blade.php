<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>AdotaPet - Abrigo Municipal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold text-indigo-700 mb-4">Animais para Adoção</h1>

        <form action="{{ route('pets.store') }}" method="POST" class="grid grid-cols-3 gap-3 mb-6">
            @csrf
            <input type="text" name="nome" placeholder="Nome do Pet" required class="border p-2 rounded">
            <input type="text" name="especie" placeholder="Espécie (Cachorro/Gato)" required class="border p-2 rounded">
            <input type="number" name="idade_meses" placeholder="Idade (em meses)" required class="border p-2 rounded">
            <button type="submit" class="col-span-3 bg-indigo-600 text-white py-2 rounded font-semibold">
                Cadastrar Animal
            </button>
        </form>

        <form action="{{ route('adocao.store') }}"  method="POST" class="grid grid-cols-3 gap-3 mb-6">
            @csrf
            <input type="text" name="adotante_nome" placeholder="Nome do solicitante" required class="border p-2 rounded">
            <input type="number" name="adotante_idade" placeholder="Idade do solicitante" required class="border p-2 rounded">
            <select name="pet_id" placeholder="Animal desejado" required class="border p-2 rounded">
                @foreach($pets as $pet)
                <option value="{{ $pet->id }}">{{ $pet->nome }}</option>
                @endforeach
            </select>
            
            <button type="submit" class="col-span-3 bg-indigo-600 text-white py-2 rounded font-semibold">
                Cadastrar Solicitação de Adoção
            </button>
        </form>

        <table class="w-full border-collapse border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2 text-left">Nome</th>
                    <th class="border p-2 text-left">Espécie</th>
                    <th class="border p-2 text-center">Idade (meses)</th>
                    <th class="border p-2 text-center">Status</th>
                    <th class="border p-2 text-center">Total de solicitações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pets as $pet)
                <tr>
                    <td class="border p-2">{{ $pet->nome }}</td>
                    <td class="border p-2">{{ $pet->especie }}</td>
                    <td class="border p-2 text-center">{{ $pet->idade_meses }}</td>
                    <td class="border p-2 text-center">{{ $pet->disponivel ? 'Disponível' : 'Indisponível' }}</td>
                    <td class="border p-2 text-center"></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>

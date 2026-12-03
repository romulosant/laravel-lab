<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Services\FreteService;

// 1. Controller responsável pelo cálculo de frete do sistema
class FreteController extends Controller
{
    // 2. Método que é chamado quando o usuário acessa a rota /frete
    public function valor(Request $request, FreteService $freteService) // 3. O Laravel injeta automaticamente o FreteService via injeção de dependência
    {
        // 4. Captura o parâmetro 'cep' da query string (?cep=01234-567), com valor padrão caso não seja informado
        $cep = $request->input('cep', '12345-678');
        // 5. Delega o cálculo do frete para o FreteService, mantendo a lógica separada do controller
        $valor = $freteService->calcularFrete($cep);

        return view('frete', compact('valor', 'cep')); // 6. Envia as variáveis $valor e $cep para a view frete.blade.php
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// 1. Controller responsável pelas diferentes formas de resposta HTTP do sistema
class RespostaController extends Controller
{
    // 2. Método que retorna uma view HTML quando o usuário acessa /resposta
    public function mostraTela()
    {
        return view('respostas'); // 3. Retorna a view respostas.blade.php
    }

    // 4. Método que retorna uma resposta JSON quando o usuário acessa /resposta/api
    public function respostaApi()
    {
        return response()->json([ // 5. Retorna dados no formato JSON em vez de HTML
            'mensagem' => 'Esta é a resposta da API',
            'status' => 'sucesso'
        ]);
    }

    // 6. Método que redireciona o usuário quando acessa /resposta/redirecionar
    public function redirecionar()
    {
        return redirect()->route('resposta.home'); // 7. Redireciona para a rota com apelido 'resposta.home'
    }
}

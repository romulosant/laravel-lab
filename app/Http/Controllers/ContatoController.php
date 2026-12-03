<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// 1. Controller responsável pela página de contato do sistema
class ContatoController extends Controller
{
    // 2. Método que é chamado quando o usuário acessa a rota /fale-conosco
    public function exibirFormulario()
    {
        return view('contato'); // 3. Retorna a view contato.blade.php com o formulário
    }
}

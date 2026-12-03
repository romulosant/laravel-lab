<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// 1. Controller responsável pela página de pedidos do sistema
class PedidoController extends Controller
{
    // 2. Método que é chamado quando o usuário acessa a rota /pedidos
    public function pedido(Request $request)
    {
        // 3. Captura o parâmetro 'produto' da query string (?produto=Camiseta), com valor padrão caso não seja informado
        $produto = $request->input('produto', 'Produto não especificado');
        // 4. Captura o parâmetro 'quantidade' da query string (?quantidade=5), com valor padrão 0
        $quantidade = $request->input('quantidade', 0);

        return view('pedido', compact('produto', 'quantidade')); // 5. Envia as variáveis para a view pedido.blade.php
    }
}


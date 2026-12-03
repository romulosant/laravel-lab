<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// 1. Controller invocável (single action): possui apenas um método, o __invoke()
class RelatorioController extends Controller
{
    // 2. O método __invoke() é chamado automaticamente quando a rota aponta direto para o controller
    public function __invoke(Request $request)
    {
        return view('relatorio'); // 3. Retorna a view relatorio.blade.php
    }
}

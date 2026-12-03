<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// 1. Controller responsável pela página inicial do sistema
class HomeController extends Controller
{
    // 2. Método que é chamado quando o usuário acessa a rota /inicio
    public function index()
    {
        return view('inicio'); // 3. Retorna a view inicio.blade.php
    }
}

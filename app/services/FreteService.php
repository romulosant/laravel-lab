<?php

namespace App\Services;

// 1. Service responsável por isolar a lógica de cálculo de frete, separando-a do controller
class FreteService
{
    // 2. Método que recebe um CEP e retorna o valor estimado do frete
    public function calcularFrete($cep)
    {
        // 3. Se o CEP for '00000-000', o frete é gratuito (R$ 0). Caso contrário, cobra R$ 20,00
        return ($cep === '00000-000') ? 0 : 20.00;
    }
}

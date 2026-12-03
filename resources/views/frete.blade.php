<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Injeção de Dependência</title>
    <!-- 5. Injetando o Tailwind CSS e o Vite -->
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen text-white">
    <div class="bg-slate-800 p-8 rounded-xl shadow-lg border border-purple-500 text-center w-full max-w-sm">
        <h1 class="text-2xl font-bold text-purple-400 mb-6">Cálculo de Frete</h1>
        
        <p class="text-slate-300">CEP Informado: <span class="font-bold text-white">{{ $cep }}</span></p>
        <p class="text-slate-300 mt-2">Valor Estimado: <span class="font-extrabold text-green-400 text-xl block mt-2">R$ {{ number_format($valor, 2, ',', '.') }}</span></p>
        
        <p class="text-xs text-slate-500 mt-6">Processado de forma isolada via Injeção de Dependência.</p>
    </div>
</body>
</html>

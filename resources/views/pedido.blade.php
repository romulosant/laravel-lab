<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resumo do Pedido</title>
    <!-- 6. Injetando o Tailwind CSS -->
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen text-white">
    <!-- 7. Estrutura estilizada com Tailwind exibindo os dados capturados -->
    <div class="bg-slate-800 p-8 rounded-xl shadow-lg border border-teal-500 text-center w-full max-w-md">
        <h1 class="text-3xl font-bold text-teal-400 mb-6">Detalhes da Requisição</h1>

        <div class="bg-slate-700 p-4 rounded-lg mb-4 text-left">
            <p class="text-slate-300">Produto recebido: <span class="font-bold text-white">{{ $produto }}</span></p>
            <p class="text-slate-300 mt-2">Quantidade: <span class="font-bold text-blue-400">{{ $quantidade }} unidades</span></p>
        </div>

        <p class="text-xs text-slate-500">Dados capturados dinamicamente pelo Controller via Request.</p>
    </div>
</body>
</html>

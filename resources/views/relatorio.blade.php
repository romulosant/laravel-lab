<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório Único</title>
    <!-- 5. Injetando o Tailwind CSS via Vite no Laravel 13 -->
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen text-white">
    <!-- 6. Estrutura do frontend provando o funcionamento do Invokable Controller -->
    <div class="bg-slate-800 p-8 rounded-xl shadow-lg border border-purple-500 text-center w-full max-w-md">
        <h1 class="text-3xl font-bold text-purple-400 mb-4">Ação Única Executada!</h1>
        <p class="text-slate-300 leading-relaxed mb-6">
            Esta tela foi processada por um <span class="font-bold text-blue-400">Controller Invocável</span>. A rota não precisou saber o nome do método, pois a classe possui apenas uma única responsabilidade.
        </p>
        <div class="px-4 py-2 bg-slate-700 rounded-lg text-sm text-slate-400">
            Método utilizado: <span class="text-teal-400 font-mono">__invoke()</span>
        </div>
    </div>
</body>
</html>

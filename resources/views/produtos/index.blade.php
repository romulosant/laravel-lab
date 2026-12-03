<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Módulo de Produtos</title>
    <!-- 4. Injetando o Tailwind CSS via Vite -->
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen text-white">
    <!-- 5. Estrutura estilizada provando que o fluxo conectou perfeitamente -->
    <div class="bg-slate-800 p-8 rounded-xl shadow-lg border border-slate-700 text-center w-full max-w-lg">
        <h1 class="text-3xl font-bold text-teal-400 mb-4">Controller de Recursos Ativo!</h1>
        <p class="text-slate-300">
            O método <span class="font-bold text-blue-400">index()</span> do seu Resource Controller assumiu o controle da página.
        </p>
    </div>
</body>
</html>

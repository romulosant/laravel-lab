<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Controller em Ação</title>
    <!-- 5. Injetando o Tailwind CSS via Vite -->
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen text-white">
    <!-- 6. Estrutura estilizada provando que o fluxo completo funcionou -->
    <div class="bg-slate-800 p-8 rounded-xl shadow-lg border border-slate-700 text-center w-96">
        <h1 class="text-3xl font-bold text-teal-400 mb-4">Controller Ativo!</h1>
        <p class="text-slate-300">A sua requisição passou pela Rota, foi processada pelo <span class="font-bold text-blue-400">HomeController</span> e entregue perfeitamente nesta View.</p>
    </div>
</body>
</html>

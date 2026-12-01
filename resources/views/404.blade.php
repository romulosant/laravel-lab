<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Página Não Encontrada</title>
    <!-- Injetando o Tailwind CSS via Vite no Laravel 13 -->
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen text-white">
    <!-- Interface estilizada focada em uma boa experiência de erro -->
    <div class="bg-slate-800 p-10 rounded-xl shadow-lg border border-slate-700 text-center w-full max-w-lg">
        <h1 class="text-7xl font-extrabold text-teal-500 mb-4">404</h1>
        <h2 class="text-2xl font-bold text-slate-200 mb-4">Página Não Encontrada</h2>
        
        <p class="text-slate-400 text-lg mb-8">
            Ops! Parece que você se perdeu. A URL que você tentou acessar não existe em nosso sistema.
        </p>
        
        <!-- Um botão para redirecionar o usuário de volta à rota inicial -->
        <a href="/" class="px-6 py-3 bg-blue-600 hover:bg-blue-500 rounded font-semibold transition-colors">
            Voltar para a Página Inicial
        </a>
    </div>
</body>
</html>

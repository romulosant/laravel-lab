<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel Administrativo</title>
    <!-- 4. Injetando o Tailwind CSS e o Vite -->
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen text-white">
    <!-- 5. Card escuro estilizado para a área administrativa -->
    <div class="bg-slate-800 p-8 rounded-xl shadow-lg border border-slate-700 text-center w-96">
        <h1 class="text-2xl font-bold text-teal-400 mb-2">Painel de Controle</h1>
        <p class="text-slate-300 mb-6">Todas as rotas daqui estão agrupadas no prefixo <span class="text-blue-400 font-bold">/admin</span>.</p>
        
        <!-- 6. Usando a rota nomeada para navegar dentro do grupo -->
        <a href="{{ route('admin.relatorios') }}" class="inline-block px-6 py-2 bg-blue-600 hover:bg-blue-500 rounded font-semibold transition-colors">
            Acessar Relatórios
        </a>
    </div>
</body>
</html>

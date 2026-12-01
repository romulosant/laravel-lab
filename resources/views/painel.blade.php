<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel Organizado</title>
    <!-- 4. Injetando o Tailwind CSS via Vite -->
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen text-white">
    <!-- 5. Estrutura do frontend estilizada com Tailwind -->
    <div class="bg-slate-800 p-8 rounded-xl shadow-lg border border-slate-700 text-center w-96">
        <h1 class="text-2xl font-bold text-blue-400 mb-6">Meu Dashboard</h1>
        
        <div class="flex flex-col space-y-4">
            <!-- 6. Usando a função route() do Laravel para criar links baseados nos apelidos, em vez de URLs fixas -->
            <a href="{{ route('painel.home') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 rounded font-semibold transition-colors">
                Atualizar Dashboard
            </a>
            
            <a href="{{ route('painel.config') }}" class="px-4 py-2 bg-slate-600 hover:bg-slate-500 rounded font-semibold transition-colors">
                Acessar Configurações
            </a>
        </div>
    </div>
</body>
</html>

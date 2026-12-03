<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Múltiplas Respostas</title>
    <!-- 5. Injetando o Tailwind CSS -->
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen text-white">
    <!-- 6. Estrutura do frontend contendo os links para testarmos os métodos do Controller -->
    <div class="bg-slate-800 p-8 rounded-xl shadow-lg border border-slate-700 text-center w-full max-w-md">
        <h1 class="text-3xl font-bold text-teal-400 mb-6">Central de Respostas</h1>
        
        <p class="text-slate-300 mb-8">
            Você está visualizando o retorno de uma <span class="font-bold text-purple-400">View</span>. Escolha abaixo qual formato de resposta o Controller deve devolver agora:
        </p>

        <div class="flex flex-col space-y-4">
            <!-- Botão que aciona a rota da API (JSON) -->
            <a href="{{ route('respostas.api') }}" target="_blank" class="px-4 py-3 bg-blue-600 hover:bg-blue-500 rounded-lg font-semibold transition-colors shadow-md">
                Ver Resposta em JSON (API)
            </a>
            
            <!-- Botão que aciona a rota de Redirecionamento -->
            <a href="{{ route('respostas.redirecionar') }}" class="px-4 py-3 bg-teal-600 hover:bg-teal-500 rounded-lg font-semibold transition-colors shadow-md text-slate-900">
                Testar Redirecionamento Invisível
            </a>
        </div>
    </div>
</body>
</html>

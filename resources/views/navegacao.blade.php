<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Navegação Inteligente</title>
    <!-- 4. Injetando o Tailwind CSS via Vite no Laravel 13 -->
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen text-white">
    <!-- 5. Estrutura do frontend estilizada com o padrão Tailwind do curso -->
    <div class="bg-slate-800 p-8 rounded-xl shadow-lg border border-slate-700 text-center w-96">
        <h1 class="text-2xl font-bold text-teal-400 mb-6">Menu Dinâmico</h1>
        
        <div class="flex flex-col space-y-4">
            <!-- 6. Usando a função route() para gerar os links dinamicamente baseados nos apelidos -->
            <a href="{{ route('sobre') }}" class="px-4 py-3 bg-blue-600 hover:bg-blue-500 rounded font-semibold transition-colors">
                Quem Somos
            </a>
            
            <a href="{{ route('contato') }}" class="px-4 py-3 bg-teal-600 hover:bg-teal-500 rounded font-semibold transition-colors">
                Falar com Suporte
            </a>
        </div>
        
        <p class="text-xs text-slate-500 mt-6">Os links acima são imunes a mudanças de URL!</p>
    </div>
</body>
</html>

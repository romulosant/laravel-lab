<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Saudação</title>
    <!-- 4. Injetando o Tailwind CSS via Vite no Laravel 13 -->
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen text-white">
    <!-- 5. Estrutura do frontend estilizada com classes utilitárias -->
    <div class="bg-slate-800 p-8 rounded-xl shadow-lg border border-slate-700 text-center w-96">
        <h1 class="text-2xl font-bold text-teal-400 mb-4">Área de Boas-Vindas</h1>
        
        <p class="text-slate-300 text-lg">
            Olá, 
            <!-- 6. O Blade imprime o nome recebido da rota -->
            <span class="font-extrabold text-blue-400">{{ $nomeUsuario }}</span>!
        </p>
        <p class="text-sm text-slate-500 mt-4">Esperamos que aproveite o sistema.</p>
    </div>
</body>
</html>

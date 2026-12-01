<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Detalhes do Produto</title>
    <!-- 3. Injetando o Tailwind CSS configurado no projeto -->
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen text-white">
    <!-- 4. Estrutura do frontend estilizada para exibir a variável com Tailwind -->
    <div class="bg-slate-800 p-8 rounded-xl shadow-lg border border-slate-700 text-center w-96">
        <h1 class="text-2xl font-bold text-blue-400 mb-4">Página do Produto</h1>
        
        <p class="text-slate-300 text-lg">
            Você está visualizando o produto de código: 
            <!-- 5. O motor Blade imprime a variável recebida do back-end -->
            <span class="font-extrabold text-teal-400 text-4xl block mt-4">#{{ $idProduto }}</span>
        </p>
    </div>
</body>
</html>

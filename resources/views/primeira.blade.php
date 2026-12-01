<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Primeira View</title>
    <!-- 4. Injetando o Tailwind CSS configurado no módulo anterior -->
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-100 flex items-center justify-center h-screen">
    <!-- 5. Estrutura do frontend estilizado com classes utilitárias do Tailwind -->
    <div class="bg-white p-8 rounded-lg shadow-md border border-slate-200 text-center">
        <h1 class="text-3xl font-bold text-teal-500 mb-2">View Carregada!</h1>
        <p class="text-slate-600">A sua rota conectou a URL com a tela visual perfeitamente.</p>
    </div>
</body>
</html>

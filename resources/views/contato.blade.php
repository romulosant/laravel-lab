<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Página de Contato</title>
    <!-- 4. Injetando o Tailwind CSS via Vite -->
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen text-white">
    <!-- 5. Estrutura estilizada com Tailwind CSS provando a conexão do método -->
    <div class="bg-slate-800 p-8 rounded-xl shadow-lg border border-slate-700 text-center w-full max-w-lg">
        <h1 class="text-3xl font-bold text-teal-400 mb-4">Conexão Estabelecida!</h1>
        <p class="text-slate-300 leading-relaxed">
            A Rota capturou a URL e transferiu a responsabilidade para o <span class="font-bold text-blue-400">ContatoController</span>. O método específico <span class="font-bold text-purple-400">exibirFormulario()</span> processou a chamada e entregou esta página.
        </p>
    </div>
</body>
</html>

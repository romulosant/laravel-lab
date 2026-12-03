<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\ContatoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\RespostaController;
use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\FreteController;

// 1. Lógica no topo: Criando a rota raiz do sistema na URL /
Route::get('/', function () {
    return view('welcome'); // 2. Retorna a view welcome.blade.php como página inicial padrão do Laravel
});

// 1. Lógica no topo: Criando uma rota que retorna apenas um texto na URL /texto
Route::get('/texto', function () {
    return 'Minha primeira rota do Laravel 13!';
});

// 2. Criando uma rota que retorna uma interface visual na URL /minha-view
Route::get('/minha-view', function () {
    return view('primeira'); // 3. O laravel buscará o arquivo primeira.blade.php
});

// 1. Lógica no topo: Agrupando todas as rotas que começam com a URL /painel
Route::prefix('painel')->group(function () {
    // 2. Esta rota acessa /painel/dashboard e recebe o apelido 'painel.home'
    Route::get('/dashboard', function () {
        return view('painel');
    })->name('painel.home');

    // 3. Esta rota acessa /painel/configuracoes e recebe o apelido 'painel.config'
    Route::get('/configuracoes', function () {
        return 'Página de Configurações Carregada!';
    })->name('painel.config');
});


/// logica de definição de url que recebe parametros:
Route::get("/produto/{id}", function ($id) {
    ///retrnando o valor da variavel pra a view
    return view('produto', ["idProduto" => $id]);
});


// 1. Lógica no topo: Criando uma rota com parâmetro opcional na URL /saudacao
Route::get('/saudacao/{nome?}', function ($nome = 'visitante') {
    // 2. Se nenhum nome for passado na URL, usa 'visitante' como valor padrão
    return view('saudacao', [
        'nomeUsuario' => $nome // 3. Envia a variável para a view saudacao.blade.php
    ]);
});

// 1. Lógica no topo: Criando a rota do menu principal com o apelido 'home'
Route::get('/menu-principal', function () {
    return view('navegacao'); // 2. Retorna a view navegacao.blade.php com os links de navegação
})->name('home');

// 1. Lógica no topo: Criando uma rota com URL aninhada em múltiplos segmentos
Route::get("empresa/nossa-historia/sobre-nos", function () {
    return 'voce esta na pasta do sobre nos'; // 2. Retorna apenas um texto simples
})->name('sobre'); // 3. Recebe o apelido 'sobre' para ser referenciada em outros lugares

// 1. Lógica no topo: Criando a rota de contato com o apelido 'contato'
Route::get('/fale-conosco', function () {
    return 'voce esta na pasta do fale conosco'; // 2. Retorna apenas um texto simples
})->name('contato');

// 1. Lógica no topo: Criando a rota do perfil atual com o apelido 'perfil.atual'
Route::get('/perfil-novo', function () {
    return view('perfil'); // 2. Retorna a view perfil.blade.php
})->name('perfil.atual');

// 1. Lógica no topo: Criando um redirecionamento da URL antiga para a nova
Route::get('perfil-antigo', function () {
    return redirect()->route('perfil.atual'); // 2. Redireciona para a rota com apelido 'perfil.atual'
});


// 1. Lógica no topo: Agrupando todas as rotas que começam com a URL /admin
Route::prefix('admin')->group(function () {
    // 2. Esta rota acessa /admin/dashboard e recebe o apelido 'admin.home'
    Route::get('/dashboard', function () {
        return view('admin'); // 3. Retorna a view admin.blade.php
    })->name('admin.home');

    // 4. Esta rota acessa /admin/relatorios e recebe o apelido 'admin.relatorios'
    Route::get('/relatorios', function () {
        return 'bem vindos de volta ao painel de relatórios'; // 5. Retorna apenas um texto simples
    })->name('admin.relatorios');
});

// 1. Lógica no topo: Registrando todas as rotas CRUD do recurso 'produtos' via controller
Route::resource('/produtos', ProdutoController::class);

// 1. Lógica no topo: Rota de fallback que captura qualquer URL não registrada
Route::fallback(function () {
    return view('404'); // 2. Retorna a view 404.blade.php como página de erro personalizada
});

// 1. Lógica no topo: Criando a rota /inicio que delega a lógica para o HomeController
Route::get('/inicio', [HomeController::class, 'index'])->name('home.index'); // 2. O método index() do controller será executado



// 1. Lógica no topo: Criando a rota /fale-conosco que delega a lógica para o ContatoController
Route::get('/fale-conosco', [ContatoController::class, 'exibirFormulario'])->name('contato.formulario'); // 2. O método exibirFormulario() do controller será executado

// 1. Lógica no topo: Criando a rota /pedidos que delega a lógica para o PedidoController
Route::get('/pedidos', [PedidoController::class, 'pedido'])->name('pedidos.index'); // 2. O método pedido() do controller será executado, recebendo dados via query string


// 1. Lógica no topo: Criando a rota /resposta que delega a lógica para o RespostaController
Route::get('/resposta', [RespostaController::class, 'mostraTela'])->name('resposta.home'); // 2. O método mostraTela() do controller será executado
Route::get('/resposta/api', [RespostaController::class, 'respostaApi'])->name('respostas.api'); // 3. O método respostaApi() do controller será executado, retornando uma resposta JSON
Route::get('/resposta/redirecionar', [RespostaController::class, 'redirecionar'])->name('respostas.redirecionar'); // 4. O método redirecionar() do controller será executado, redirecionando para a rota 'resposta


// 1. Lógica no topo: Criando a rota /gerar-relatorio que usa um controller invocável (single action)
Route::get('/gerar-relatorio', RelatorioController::class)->name('relatorio'); // 2. Como o controller possui o método __invoke(), ele é chamado automaticamente sem precisar especificar o método


// 1. Lógica no topo: Criando a rota /frete que delega a lógica para o FreteController
Route::get('/frete', [FreteController::class, 'valor'])->name('frete.valor'); // 2. O método valor() do controller será executado, usando injeção de dependência do FreteService

<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

session_start();

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) return;

    $relative = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';

    if (file_exists($file)) require $file;
});

use App\Core\Router;
use App\Controllers\UsuarioController;
use App\Controllers\LivroController;
use App\Controllers\AutorController;
use App\Controllers\LocacaoController;
use App\Controllers\LivroAutorController;

$router = new Router();

$router->get('/', [UsuarioController::class, 'index']);
$router->get('/usuarios', [UsuarioController::class, 'index']);
$router->get('/usuarios/{pg}', [UsuarioController::class, 'index']);
$router->get('/usuarios/novo', [UsuarioController::class, 'create']);
$router->post('/usuarios/store', [UsuarioController::class, 'store']);
$router->get('/usuarios/editar/{id}', [UsuarioController::class, 'edit']);
$router->post('/usuarios/atualizar/{id}', [UsuarioController::class, 'update']);
$router->get('/usuarios/excluir/{id}', [UsuarioController::class, 'delete']);

$router->get('/', [AutorController::class, 'index']);
$router->get('/autores', [AutorController::class, 'index']);
$router->get('/autores/{pg}', [AutorController::class, 'index']);
$router->get('/autores/novo', [AutorController::class, 'create']);
$router->post('/autores/store', [AutorController::class, 'store']);
$router->get('/autores/editar/{id}', [AutorController::class, 'edit']);
$router->post('/autores/atualizar/{id}', [AutorController::class, 'update']);
$router->get('/autores/excluir/{id}', [AutorController::class, 'delete']);

$router->get('/', [LocacaoController::class, 'index']);
$router->get('/locacao', [LocacaoController::class, 'index']);
$router->get('/locacao/{pg}', [LocacaoController::class, 'index']);
$router->get('/locacao/novo', [LocacaoController::class, 'create']);
$router->post('/locacao/store', [LocacaoController::class, 'store']);
$router->get('/locacao/editar/{id}', [LocacaoController::class, 'edit']);
$router->post('/locacao/atualizar/{id}', [LocacaoController::class, 'update']);
$router->get('/locacao/excluir/{id}', [LocacaoController::class, 'delete']);

$router->get('/', [LivroAutorController::class, 'index']);
$router->get('/livros_autores', [LivroAutorController::class, 'index']);
$router->get('/livros_autores/{pg}', [LivroAutorController::class, 'index']);
$router->get('/livros_autores/novo', [LivroAutorController::class, 'create']);
$router->post('/livros_autores/store', [LivroAutorController::class, 'store']);
$router->get('/livros_autores/editar/{id}', [LivroAutorController::class, 'edit']);
$router->post('/livros_autores/atualizar/{id}', [LivroAutorController::class, 'update']);
$router->get('/livros_autores/excluir/{id}', [LivroAutorController::class, 'delete']);

$router->get('/', [LivroController::class, 'index']);
$router->get('/livros', [LivroController::class, 'index']);
$router->get('/livros/{pg}', [LivroController::class, 'index']);
$router->get('/livros/novo', [LivroController::class, 'create']);
$router->post('/livros/store', [LivroController::class, 'store']);
$router->get('/livros/editar/{id}', [LivroController::class, 'edit']);
$router->post('/livros/atualizar/{id}', [LivroController::class, 'update']);
$router->get('/livros/excluir/{id}', [LivroController::class, 'delete']);
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
<?php
use App\Core\Flash;
$flash = Flash::get();

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

function ativo(string $rota, string $path): string {
  // marca ativo quando a URL começa com a rota do menu
  return (strpos($path, $rota) === 0) ? 'active' : '';
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($title ?? 'Biblioteca') ?></title>
  <link rel="stylesheet" href="/assets/style.css">
  <script src="/assets/app.js" defer></script>
</head>
<body>

<header class="topbar">
  <div class="brand">📚 Biblioteca MVC</div>

  <nav class="menu">
    <a class="<?= ativo('/usuarios', $path) ?>" href="/usuarios">Usuários</a>
    <a class="<?= ativo('/autores', $path) ?>" href="/autores">Autores</a>
    <a class="<?= ativo('/livros', $path) ?>" href="/livros">Livros</a>
    <a class="<?= ativo('/locacao', $path) ?>" href="/locacao">Locações</a>
    <a class="<?= ativo('/livros_autores', $path) ?>" href="/livros_autores">Livro ↔ Autores</a>
  </nav>
</header>

<main class="container">

<?php if ($flash): ?>
  <div class="alert <?= $flash['type'] === 'success' ? 'alert-success' : 'alert-error' ?>">
    <?= htmlspecialchars($flash['message']) ?>
  </div>
<?php endif; ?>
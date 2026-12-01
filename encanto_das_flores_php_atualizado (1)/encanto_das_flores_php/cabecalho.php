<?php
$tituloPagina = $tituloPagina ?? 'Encanto das Flores';
$paginaAtual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($tituloPagina, ENT_QUOTES, 'UTF-8') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="inicial.css">
  <?php if ($paginaAtual === 'produtos.php'): ?>
    <link rel="stylesheet" href="produtos.css">
  <?php elseif ($paginaAtual === 'contato.php'): ?>
    <link rel="stylesheet" href="contato.css">
  <?php endif; ?>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
  <div class="container">
    <a class="navbar-brand" href="inicial.php">Encanto das Flores</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Abrir menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link <?= $paginaAtual === 'inicial.php' ? 'active' : '' ?>" href="inicial.php">Início</a></li>
        <li class="nav-item"><a class="nav-link <?= $paginaAtual === 'produtos.php' ? 'active' : '' ?>" href="produtos.php">Produtos</a></li>
        <li class="nav-item"><a class="nav-link <?= $paginaAtual === 'contato.php' ? 'active' : '' ?>" href="contato.php">Contato</a></li>
      </ul>
    </div>
  </div>
</nav>

<?php
$tituloPagina = 'Contato - Encanto das Flores';
$erros = [];
$enviado = false;
$nome = $email = $telefone = $endereco = $assunto = $mensagem = '';
$produto = trim($_GET['produto'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');
    $assunto = trim($_POST['assunto'] ?? '');
    $mensagem = trim($_POST['mensagem'] ?? '');

    if ($nome === '' || $email === '' || $telefone === '' || $endereco === '' || $assunto === '' || $mensagem === '') {
        $erros[] = 'Preencha todos os campos obrigatórios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Informe um endereço de e-mail válido.';
    } else {
        $enviado = true;
    }
}
include 'cabecalho.php';
?>
<section class="py-5">
  <div class="container text-center">
    <h1 class="text-success">Entre em contato</h1>
    <p>Preencha o formulário abaixo para falar com a Encanto das Flores.</p>
  </div>
</section>
<section class="container pb-5">
  <div class="formulario">
    <h2>Fale conosco</h2>
    <p>Envie sua mensagem e entraremos em contato.</p>
    <div id="mensagemValidacao" class="mt-3" aria-live="polite"></div>
    <?php if ($enviado): ?>
      <div class="alert alert-success" role="status">
        Obrigada, <?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?>! Sua mensagem foi validada e recebida nesta demonstração.
      </div>
    <?php else: ?>
      <?php if (!empty($erros)): ?>
        <div class="alert alert-danger" role="alert">
          <?php foreach ($erros as $erro): ?>
            <p class="mb-0"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></p>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <form id="formContato" method="POST" action="contato.php" novalidate>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="nome" class="form-label">Nome *</label>
            <input type="text" class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?>" required>
          </div>
          <div class="col-md-6 mb-3">
            <label for="email" class="form-label">E-mail *</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
          </div>
          <div class="col-md-6 mb-3">
            <label for="telefone" class="form-label">Telefone *</label>
            <input type="tel" class="form-control" id="telefone" name="telefone" value="<?= htmlspecialchars($telefone, ENT_QUOTES, 'UTF-8') ?>" required>
          </div>
          <div class="col-md-6 mb-3">
            <label for="endereco" class="form-label">Endereço *</label>
            <input type="text" class="form-control" id="endereco" name="endereco" value="<?= htmlspecialchars($endereco, ENT_QUOTES, 'UTF-8') ?>" required>
          </div>
          <div class="col-md-6 mb-3">
            <label for="assunto" class="form-label">Assunto *</label>
            <select class="form-select" id="assunto" name="assunto" required>
              <option value="">Selecione uma opção</option>
              <?php foreach (['pedido' => 'Fazer um pedido', 'duvida' => 'Dúvida sobre produtos', 'orcamento' => 'Solicitar orçamento', 'outro' => 'Outro assunto'] as $valor => $rotulo): ?>
                <option value="<?= $valor ?>" <?= $assunto === $valor ? 'selected' : '' ?>><?= $rotulo ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12 mb-3">
            <label for="mensagem" class="form-label">Mensagem *</label>
            <textarea class="form-control" id="mensagem" name="mensagem" rows="5" required><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></textarea>
          </div>
        </div>
        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" id="novidades" name="novidades" value="sim">
          <label class="form-check-label" for="novidades">Quero receber novidades da floricultura.</label>
        </div>
        <button type="submit" class="btn btn-success">Enviar mensagem</button>
        <button type="reset" class="btn btn-secondary">Limpar</button>
      </form>
    <?php endif; ?>
  </div>
</section>
<section class="informacoes">
  <div class="container text-center">
    <h2>Outras formas de contato</h2>
    <p>Telefone: (22) 99999-9999</p>
    <p>E-mail: contato@encantodasflores.com</p>
    <p>Endereço: Rua das Flores, 100 - Centro</p>
  </div>
</section>
<?php include 'rodape.php'; ?>

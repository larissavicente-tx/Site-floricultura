<?php
$tituloPagina = 'Produtos - Encanto das Flores';
include 'dados.php';
include 'cabecalho.php';
function formatarPreco(float $valor): string {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}
?>
<section class="py-5">
  <div class="container text-center">
    <h1 class="text-success">Nossos Produtos</h1>
    <p>Confira nossas flores, buquês e arranjos preparados para diferentes ocasiões.</p>
  </div>
</section>
<section class="container pb-5">
  <div class="row">
    <?php foreach ($produtos as $produto): ?>
      <div class="col-12 col-md-6 col-lg-4 mb-4">
        <div class="card h-100 produto-card">
          <img src="<?= htmlspecialchars($produto['imagem'], ENT_QUOTES, 'UTF-8') ?>" class="card-img-top" alt="<?= htmlspecialchars($produto['nome'], ENT_QUOTES, 'UTF-8') ?>">
          <div class="card-body d-flex flex-column">
            <span class="categoria"><?= htmlspecialchars($produto['categoria'], ENT_QUOTES, 'UTF-8') ?></span>
            <h5 class="card-title mt-2"><?= htmlspecialchars($produto['nome'], ENT_QUOTES, 'UTF-8') ?></h5>
            <p class="card-text"><?= htmlspecialchars($produto['descricao'], ENT_QUOTES, 'UTF-8') ?></p>
            <h4><?= formatarPreco((float) $produto['preco']) ?></h4>
            <?php if ($produto['disponivel']): ?>
              <span class="badge bg-success mb-3">Disponível</span>
              <a href="contato.php?produto=<?= urlencode($produto['nome']) ?>" class="btn btn-success mt-auto">Tenho interesse</a>
            <?php else: ?>
              <span class="badge bg-secondary mb-3">Indisponível no momento</span>
              <button class="btn btn-secondary mt-auto" disabled>Produto indisponível</button>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php include 'rodape.php'; ?>

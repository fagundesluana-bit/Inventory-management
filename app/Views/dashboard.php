<?php
$pageTitle = 'Visão geral'; $active = 'dashboard';
require __DIR__ . '/layout/header.php';
?>
<section class="page-heading"><div><p class="eyebrow">PORTFÓLIO BACK-END · PHP + MYSQL</p><h1>Visão geral</h1><p class="muted">Acompanhe os indicadores e a situação atual do estoque.</p></div><a class="btn primary" href="index.php?action=produto-novo">＋ Novo produto</a></section>
<section class="stats-grid">
<article class="stat-card"><span>Produtos cadastrados</span><strong><?= (int)$stats['total'] ?></strong><small>Itens no catálogo</small><i>▤</i></article>
<article class="stat-card"><span>Valor em estoque</span><strong>R$ <?= number_format((float)$stats['valor'], 2, ',', '.') ?></strong><small>Estimativa pelo custo</small><i>R$</i></article>
<article class="stat-card"><span>Estoque baixo</span><strong><?= (int)$stats['baixo'] ?></strong><small>No mínimo ou abaixo</small><i>!</i></article>
<article class="stat-card"><span>Movimentações (30 dias)</span><strong><?= (int)$stats['movimentacoes'] ?></strong><small>Entradas e saídas</small><i>⇄</i></article>
</section>
<section class="panel"><div class="panel-heading"><div><h2>Movimentações recentes</h2><p class="muted small">Últimas entradas e saídas registradas.</p></div><a class="text-link" href="index.php?action=movimentacoes">Ver histórico →</a></div>
<?php if (!$movimentacoes): ?><div class="empty-state">Ainda não há movimentações registradas.</div><?php else: ?>
<div class="activity-list"><?php foreach ($movimentacoes as $m): ?>
<div class="activity-row"><span class="movement-icon <?= e($m['tipo']) ?>"><?= $m['tipo'] === 'entrada' ? '↓' : '↑' ?></span><div><strong><?= e($m['produto_nome']) ?> · <?= $m['tipo'] === 'entrada' ? 'Entrada' : 'Saída' ?> de <?= (int)$m['quantidade'] ?> unidade(s)</strong><small><?= e($m['admin_nome'] ?? 'Administrador') ?> · <?= e(date('d/m/Y H:i', strtotime($m['criado_em']))) ?></small></div><span class="tag">Saldo: <?= (int)$m['saldo_posterior'] ?></span></div>
<?php endforeach; ?></div><?php endif; ?></section>
<?php require __DIR__ . '/layout/footer.php'; ?>

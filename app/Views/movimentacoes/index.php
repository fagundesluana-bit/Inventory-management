<?php
$pageTitle = 'Movimentações'; $active = 'movimentacoes';
require __DIR__ . '/../layout/header.php';
?>
<section class="page-heading"><div><p class="eyebrow">AUDITORIA DE ESTOQUE</p><h1>Histórico de movimentações</h1><p class="muted">Consulte entradas e saídas registradas no sistema.</p></div><a class="btn primary" href="index.php?action=produtos">Gerenciar produtos</a></section>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>DATA</th><th>PRODUTO</th><th>TIPO</th><th>QUANTIDADE</th><th>SALDO ANTERIOR</th><th>SALDO FINAL</th><th>RESPONSÁVEL</th><th>OBSERVAÇÃO</th></tr></thead><tbody>
<?php if (!$movimentacoes): ?><tr><td colspan="8" class="empty-state">Nenhuma movimentação registrada.</td></tr><?php else: foreach ($movimentacoes as $m): ?>
<tr><td><?= e(date('d/m/Y H:i',strtotime($m['criado_em']))) ?></td><td><strong><?= e($m['produto_nome']) ?></strong><small class="cell-sub"><?= e($m['sku']) ?></small></td><td><span class="status <?= $m['tipo']==='entrada'?'ativo':'inativo' ?>"><?= e(ucfirst($m['tipo'])) ?></span></td><td><?= (int)$m['quantidade'] ?></td><td><?= (int)$m['saldo_anterior'] ?></td><td><strong><?= (int)$m['saldo_posterior'] ?></strong></td><td><?= e($m['admin_nome'] ?? 'Administrador') ?></td><td><?= e($m['observacao'] ?? '—') ?></td></tr>
<?php endforeach; endif; ?></tbody></table></div></section>
<?php require __DIR__ . '/../layout/footer.php'; ?>

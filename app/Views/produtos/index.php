<?php
$pageTitle = 'Produtos'; $active = 'produtos';
require __DIR__ . '/../layout/header.php';
?>
<section class="page-heading"><div><p class="eyebrow">GERENCIAMENTO</p><h1>Produtos cadastrados</h1><p class="muted">Cadastre, consulte, edite e acompanhe os níveis de estoque.</p></div><a class="btn primary" href="index.php?action=produto-novo">＋ Novo produto</a></section>
<section class="panel">
<form class="filters" method="get">
<input type="hidden" name="action" value="produtos">
<input class="field search-field" type="search" name="q" value="<?= e($term) ?>" placeholder="Buscar por produto ou SKU...">
<select class="field select-field" name="categoria"><option value="">Todas as categorias</option><?php foreach ($categorias as $cat): ?><option value="<?= (int)$cat['id'] ?>" <?= $category === (string)$cat['id'] ? 'selected' : '' ?>><?= e($cat['nome']) ?></option><?php endforeach; ?></select>
<select class="field select-field" name="estoque"><option value="">Todos os níveis</option><option value="disponivel" <?= $stock === 'disponivel' ? 'selected' : '' ?>>Disponível</option><option value="baixo" <?= $stock === 'baixo' ? 'selected' : '' ?>>Estoque baixo</option><option value="zerado" <?= $stock === 'zerado' ? 'selected' : '' ?>>Zerado</option></select>
<button class="btn secondary" type="submit">Pesquisar</button><a class="btn ghost" href="index.php?action=produtos">Limpar</a>
</form>
<div class="table-meta"><strong><?= $total ?></strong> produto(s) encontrado(s)</div>
<div class="table-wrap"><table><thead><tr><th>PRODUTO</th><th>SKU</th><th>CATEGORIA</th><th>QUANTIDADE</th><th>PREÇO DE VENDA</th><th>SITUAÇÃO</th><th>AÇÕES</th></tr></thead><tbody>
<?php if (!$produtos): ?><tr><td colspan="7" class="empty-state">Nenhum produto encontrado.</td></tr><?php else: foreach ($produtos as $p): ?>
<tr>
<td><div class="user-cell"><span class="user-avatar"><?= e(mb_strtoupper(mb_substr($p['nome'],0,1))) ?></span><span><strong><?= e($p['nome']) ?></strong><small><?= e($p['descricao'] ?: 'Sem descrição') ?></small></span></div></td>
<td><?= e($p['sku']) ?></td><td><?= e($p['categoria_nome'] ?? 'Sem categoria') ?></td>
<td><strong><?= (int)$p['quantidade'] ?></strong><small class="cell-sub">Mínimo: <?= (int)$p['estoque_minimo'] ?></small></td>
<td>R$ <?= number_format((float)$p['preco_venda'],2,',','.') ?></td>
<td><?php if ((int)$p['quantidade'] === 0): ?><span class="status inativo">Zerado</span><?php elseif ((int)$p['quantidade'] <= (int)$p['estoque_minimo']): ?><span class="status warning">Estoque baixo</span><?php else: ?><span class="status ativo">Disponível</span><?php endif; ?></td>
<td><div class="row-actions">
<a class="btn tiny secondary" href="index.php?action=produto-editar&id=<?= (int)$p['id'] ?>">Editar</a>
<a class="btn tiny ghost" href="index.php?action=estoque&id=<?= (int)$p['id'] ?>">Movimentar</a>
<form method="post" action="index.php?action=produto-excluir" class="inline-form" onsubmit="return confirm('Excluir este produto e seu histórico de movimentações?')"><input type="hidden" name="_csrf" value="<?= e(Csrf::token()) ?>"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn tiny danger" type="submit">Excluir</button></form>
</div></td></tr>
<?php endforeach; endif; ?></tbody></table></div>
<?php if ($pages > 1): ?><nav class="pagination" aria-label="Paginação"><?php for ($p=1;$p<=$pages;$p++): ?><a class="<?= $p===$page?'current':'' ?>" href="?action=produtos&amp;q=<?= urlencode($term) ?>&amp;categoria=<?= urlencode($category) ?>&amp;estoque=<?= urlencode($stock) ?>&amp;page=<?= $p ?>"><?= $p ?></a><?php endfor; ?></nav><?php endif; ?>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>

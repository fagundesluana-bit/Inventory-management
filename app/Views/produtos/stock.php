<?php
$pageTitle = 'Movimentar estoque'; $active = 'produtos';
require __DIR__ . '/../layout/header.php';
?>
<section class="page-heading"><div><p class="eyebrow">CONTROLE DE ESTOQUE</p><h1>Movimentar estoque</h1><p class="muted">Registre uma entrada ou saída para manter o histórico atualizado.</p></div><a class="btn secondary" href="index.php?action=produtos">← Voltar</a></section>
<section class="panel form-panel">
<div class="stock-summary"><div><span>Produto</span><strong><?= e($produto['nome']) ?></strong><small>SKU: <?= e($produto['sku']) ?></small></div><div><span>Saldo disponível</span><strong><?= (int)$produto['quantidade'] ?> unidade(s)</strong><small>Estoque mínimo: <?= (int)$produto['estoque_minimo'] ?></small></div></div>
<?php if ($erro): ?><div class="alert error"><?= e($erro) ?></div><?php endif; ?>
<form method="post" class="stack-form"><input type="hidden" name="_csrf" value="<?= e(Csrf::token()) ?>">
<label>Tipo de movimentação<select class="field" name="tipo" required><option value="">Selecione</option><option value="entrada" <?= ($_POST['tipo'] ?? '') === 'entrada' ? 'selected' : '' ?>>Entrada — adicionar ao estoque</option><option value="saida" <?= ($_POST['tipo'] ?? '') === 'saida' ? 'selected' : '' ?>>Saída — retirar do estoque</option></select></label>
<label>Quantidade<input class="field" type="number" name="quantidade" min="1" step="1" required value="<?= e($_POST['quantidade'] ?? '') ?>" placeholder="Informe a quantidade"></label>
<label>Observação (opcional)<input class="field" name="observacao" maxlength="255" value="<?= e($_POST['observacao'] ?? '') ?>" placeholder="Ex.: Compra de fornecedor, venda, ajuste..."></label>
<div class="form-actions"><a class="btn secondary" href="index.php?action=produtos">Cancelar</a><button class="btn primary" type="submit">Registrar movimentação</button></div>
</form></section>
<?php require __DIR__ . '/../layout/footer.php'; ?>

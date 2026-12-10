<?php
$pageTitle = $titulo; $active = 'produtos';
require __DIR__ . '/../layout/header.php';
?>
<section class="page-heading"><div><p class="eyebrow">GERENCIAMENTO</p><h1><?= e($titulo) ?></h1><p class="muted">Preencha os dados para <?= isset($produto) ? 'atualizar' : 'cadastrar' ?> o produto.</p></div><a class="btn secondary" href="index.php?action=produtos">← Voltar</a></section>
<section class="panel form-panel">
<?php if ($erros): ?><div class="alert error"><strong>Verifique os campos:</strong><ul><?php foreach ($erros as $erro): ?><li><?= e($erro) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="stack-form">
<input type="hidden" name="_csrf" value="<?= e(Csrf::token()) ?>">
<div class="form-grid">
<label>Nome do produto<input class="field" name="nome" maxlength="140" required value="<?= e($data['nome'] ?? '') ?>" placeholder="Ex.: Teclado mecânico"></label>
<label>SKU / Código<input class="field" name="sku" maxlength="60" required value="<?= e($data['sku'] ?? '') ?>" placeholder="Ex.: TEC-001"></label>
<label>Categoria<select class="field" name="categoria_id"><option value="">Sem categoria</option><?php foreach ($categorias as $cat): ?><option value="<?= (int)$cat['id'] ?>" <?= (string)($data['categoria_id'] ?? '') === (string)$cat['id'] ? 'selected' : '' ?>><?= e($cat['nome']) ?></option><?php endforeach; ?></select></label>
<label>Estoque mínimo<input class="field" type="number" name="estoque_minimo" min="0" step="1" required value="<?= e($data['estoque_minimo'] ?? 0) ?>"></label>
<label>Preço de custo (R$)<input class="field" type="number" name="preco_custo" min="0" step="0.01" required value="<?= e($data['preco_custo'] ?? '0.00') ?>"></label>
<label>Preço de venda (R$)<input class="field" type="number" name="preco_venda" min="0" step="0.01" required value="<?= e($data['preco_venda'] ?? '0.00') ?>"></label>
<?php if (!isset($produto)): ?><label>Quantidade inicial<input class="field" type="number" name="quantidade" min="0" step="1" required value="<?= e($data['quantidade'] ?? 0) ?>"><small class="field-help">Se maior que zero, será registrada uma entrada inicial no histórico.</small></label><?php else: ?><div class="readonly-stock"><span>Estoque atual</span><strong><?= (int)$produto['quantidade'] ?> unidade(s)</strong><small>Para alterar o saldo, use “Movimentar estoque”.</small></div><?php endif; ?>
</div>
<label>Descrição<textarea class="field textarea" name="descricao" rows="4" maxlength="2000" placeholder="Detalhes e características do produto..."><?= e($data['descricao'] ?? '') ?></textarea></label>
<div class="form-actions"><a class="btn secondary" href="index.php?action=produtos">Cancelar</a><button class="btn primary" type="submit">Salvar produto</button></div>
</form></section>
<?php require __DIR__ . '/../layout/footer.php'; ?>

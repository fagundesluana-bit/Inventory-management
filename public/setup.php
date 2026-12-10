<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Core/helpers.php';
require_once __DIR__ . '/../app/Core/Csrf.php';
require_once __DIR__ . '/../app/Models/Inventario.php';

try {
    $model = new Inventario(Database::connect());
    if ($model->adminExists()) {
        http_response_code(403);
        exit('O administrador inicial já foi criado. Por segurança, o instalador está bloqueado. <a href="index.php?action=login">Ir para o login</a>.');
    }
    $errors = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        Csrf::validate();
        $nome = trim((string) ($_POST['nome'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $senha = (string) ($_POST['senha'] ?? '');
        if (mb_strlen($nome) < 2) $errors[] = 'Informe um nome com pelo menos 2 caracteres.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Informe um e-mail válido.';
        if (strlen($senha) < 8) $errors[] = 'A senha precisa ter pelo menos 8 caracteres.';
        if (!$errors) {
            $model->createFirstAdmin($nome, $email, $senha);
            header('Location: index.php?action=login');
            exit;
        }
    }
} catch (Throwable $e) {
    http_response_code(500);
    exit('Não foi possível iniciar o instalador. Confira se o banco foi criado e se config/database.php está correto.');
}
?>
<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Configurar administrador</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="auth-page"><section class="auth-card">
<div class="brand auth-brand"><span class="brand-mark">I</span><span><strong>INVENTORY SYSTEM</strong><small>CONFIGURAÇÃO INICIAL</small></span></div>
<p class="eyebrow">PRIMEIRO ACESSO</p><h1>Criar administrador</h1><p class="muted">Cadastre a conta que terá acesso ao painel.</p>
<?php if ($errors): ?><div class="alert error"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="stack-form">
<input type="hidden" name="_csrf" value="<?= e(Csrf::token()) ?>">
<label>Nome<input class="field" name="nome" required value="<?= e($_POST['nome'] ?? '') ?>"></label>
<label>E-mail<input class="field" type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
<label>Senha<input class="field" type="password" name="senha" minlength="8" required></label>
<button class="btn primary full" type="submit">Criar administrador</button>
</form></section></body></html>

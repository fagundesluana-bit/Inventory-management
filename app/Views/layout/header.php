<?php $flashMessage = consumeFlash(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? 'Painel') ?> | Inventory Management System</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body><div class="app-shell">
<aside class="sidebar">
<a class="brand" href="index.php"><span class="brand-mark">I</span><span><strong>INVENTORY SYSTEM</strong><small>PAINEL ADMINISTRATIVO</small></span></a>
<p class="nav-label">MENU PRINCIPAL</p>
<a class="nav-link <?= ($active ?? '') === 'dashboard' ? 'active' : '' ?>" href="index.php">▦ <span>Visão geral</span></a>
<a class="nav-link <?= ($active ?? '') === 'produtos' ? 'active' : '' ?>" href="index.php?action=produtos">▤ <span>Produtos</span></a>
<a class="nav-link <?= ($active ?? '') === 'movimentacoes' ? 'active' : '' ?>" href="index.php?action=movimentacoes">⇄ <span>Movimentações</span></a>
<div class="sidebar-bottom">Projeto de portfólio<br><span>PHP · MySQL · PDO · MVC</span></div>
</aside>
<main class="main-content">
<header class="topbar"><span class="breadcrumb">Painel administrativo / <?= e($pageTitle ?? 'Visão geral') ?></span>
<div class="account"><span class="avatar"><?= e(mb_strtoupper(mb_substr(Auth::name(), 0, 1))) ?></span><span><?= e(Auth::name()) ?></span><a href="index.php?action=logout">Sair</a></div></header>
<?php if ($flashMessage): ?><div class="alert <?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div><?php endif; ?>

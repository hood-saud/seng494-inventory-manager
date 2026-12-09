<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title ?? 'Inventory Manager') ?> · Stockroom</title><link rel="stylesheet" href="assets/app.css"></head>
<body><header class="site-header"><a class="brand" href="<?= e(url('products.index')) ?>"><span class="brand-icon">S</span> Stockroom <small>Inventory Manager</small></a>
<nav aria-label="Main navigation"><?php if (! empty($_SESSION['user'])) { ?>
<a href="<?= e(url('products.index')) ?>">Products</a><a href="<?= e(url('suppliers.index')) ?>">Suppliers</a>
<span class="user-name"><?= e($_SESSION['user']['name']) ?> <span class="badge"><?= e($_SESSION['user']['role']) ?></span></span>
<form method="post" action="<?= e(url('logout')) ?>"><?= csrf_field() ?><button class="button secondary">Log out</button></form>
<?php } else { ?><span class="muted">Custom MVC edition</span><?php } ?></nav></header>
<main class="container">
<?php if (isset($_SESSION['success'])) { ?><div class="notice success" role="status"><?= e($_SESSION['success']) ?></div><?php unset($_SESSION['success']);
} ?>

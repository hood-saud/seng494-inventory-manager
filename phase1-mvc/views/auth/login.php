<div class="auth-grid"><section><p class="eyebrow">YOUR INVENTORY, IN ONE PLACE</p><h1>Keep stock.<br>Stay organised.</h1><p class="lead">Manage products and suppliers with a clear view of what is available.</p><div class="accent-line"></div></section>
<section class="panel"><h2>Welcome back</h2><p class="muted">Sign in to your inventory account.</p>
<?php if ($error) { ?><div class="notice error" role="alert"><?= e($error) ?></div><?php } ?>
<form method="post" action="<?= e(url('login')) ?>"><?= csrf_field() ?>
<label for="email">Email address</label><input id="email" name="email" type="email" required autocomplete="username" value="<?= e($email) ?>">
<label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password">
<button class="button wide">Sign in</button></form></section></div>
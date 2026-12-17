<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login · <?=e(app_name())?></title><link rel="stylesheet" href="<?=e(app_url("assets/css/app.css"))?>"><style>:root{--brand:<?=e(primary_color())?>}</style></head>
<body><main class="auth-wrap"><div class="card auth-card"><div class="brand center"><div class="brand-mark"><?=e(mb_substr(app_name(),0,1))?></div><div><strong><?=e(app_name())?></strong><small>Sign in to your workspace</small></div></div>
<h1>Welcome back</h1><?php if(!empty($error)):?><div class="alert alert-error"><?=e($error)?></div><?php endif;?>
<?php foreach(flashes() as $fl):?><div class="alert alert-<?=e($fl["type"])?>"><?=e($fl["msg"])?></div><?php endforeach;?>
<form method="post" action="<?=e(app_url("login"))?>"><?=csrf_field()?>
<label>Email<input type="email" name="email" required autocomplete="email"></label>
<label>Password<input type="password" name="password" required autocomplete="current-password"></label>
<button class="btn btn-primary btn-block" type="submit">Log in</button></form>
<p class="muted center"><a href="<?=e(app_url("forgot-password"))?>">Forgot password?</a></p></div></main></body></html>

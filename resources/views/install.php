<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Install · Staff &amp; Workforce</title><link rel="stylesheet" href="<?=e(app_url("assets/css/app.css"))?>"></head>
<body><main class="auth-wrap"><div class="card auth-card wide"><h1>Install Staff &amp; Workforce Management</h1>
<p class="muted">Before installing: create a MySQL database in Hostinger hPanel and put its details in <code>.env</code> (DB_HOST, DB_NAME, DB_USER, DB_PASS). This installer creates all tables, roles, permissions, your organisation and the super admin, then locks itself.</p>
<?php if(!empty($error)):?><div class="alert alert-error"><?=e($error)?></div><?php endif;?>
<form method="post" action="<?=e(app_url("install"))?>"><?=csrf_field()?>
<div class="grid2"><label>App / product name<input name="app_name" value="<?=e(envv("APP_NAME","Staff & Workforce Management"))?>" required></label>
<label>Brand colour<input type="color" name="primary_color" value="#9a3f22"></label>
<label>Organisation name<input name="organisation_name" required placeholder="Your group / organisation"></label>
<label>First company name<input name="company_name" placeholder="Defaults to organisation name"></label>
<label>Admin full name<input name="admin_name" required></label>
<label>Admin email<input type="email" name="admin_email" required></label>
<label>Admin password (min 10)<input type="password" name="admin_password" required minlength="10"></label>
<label class="check"><input type="checkbox" name="demo" value="1"> Include demo data (2 demo companies, demo manager/employee logins — removable in Settings)</label></div>
<button class="btn btn-primary btn-block" type="submit">Install now</button></form>
<p class="muted">Demo logins (if selected): manager@demo.example / employee@demo.example · password <code>DemoPass123!</code> (forced change on first login).</p>
</div></main></body></html>

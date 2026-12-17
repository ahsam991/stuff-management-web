<div class="card narrow"><h1>Branding &amp; Settings (white-label)</h1><p class="muted">Rebrand the product for each buyer: name, logo text and colour apply across the app.</p>
<form method="post" action="<?=e(app_url("settings-page"))?>"><?=csrf_field()?>
<label>App name<input name="app_name" value="<?=e(setting("app_name",app_name()))?>"></label>
<label>Logo text<input name="logo_text" value="<?=e(setting("logo_text",app_name()))?>"></label>
<label>Primary colour<input type="color" name="primary_color" value="<?=e(primary_color())?>"></label>
<label>Support email<input type="email" name="support_email" value="<?=e(setting("support_email",""))?>"></label>
<button class="btn btn-primary">Save branding</button></form></div>
<div class="card narrow"><h2>Demo data</h2><p class="muted">Remove demo companies (Demo Company A/B), demo users (@demo.example) and their records before going live.</p>
<form method="post" action="<?=e(app_url("settings/remove-demo"))?>" onsubmit="return confirm('Remove all demo data?')"><?=csrf_field()?><button class="btn btn-danger">Remove demo data</button></form></div>
<div class="card narrow"><h2>System</h2><p>Version: <strong>1.1.0</strong><br>PHP: <?=e(PHP_VERSION)?><br>Database driver: <?=e(\App\Models\Database::driver())?></p>
<p class="muted">Back up your MySQL database (phpMyAdmin export) and the private <code>storage/</code> folder regularly.</p></div>

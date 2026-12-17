<div class="card narrow"><h1>Change your password</h1><p class="muted">For security, you must set a new password before continuing.</p>
<form method="post" action="<?=e(app_url("change-password"))?>"><?=csrf_field()?><label>New password (min 10 characters)<input type="password" name="password" required minlength="10" autocomplete="new-password"></label>
<label>Confirm password<input type="password" name="password_confirmation" required minlength="10" autocomplete="new-password"></label>
<button class="btn btn-primary" type="submit">Save new password</button></form></div>

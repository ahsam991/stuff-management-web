<?php
namespace App\Controllers;
use App\Models\Model; use App\Services\AuthService; use App\Middleware\AuthMiddleware;
class AuthController extends BaseController{
 public function loginForm(){ if(AuthService::user()) redirect("dashboard"); $this->plain("auth/login",["error"=>null]); }
 public function login(){
  csrf_check(); $email=strtolower(trim($_POST["email"]??"")); $pass=$_POST["password"]??"";
  $ip=$_SERVER["REMOTE_ADDR"]??"";
  try{ $fails=(int)Model::scalar("SELECT COUNT(*) FROM login_attempts WHERE email=? AND success=0 AND attempted_at > ?",[$email,date("Y-m-d H:i:s",time()-900)]); }catch(\Throwable $e){ $fails=0; }
  if($fails>=5){ $this->plain("auth/login",["error"=>"Too many failed attempts. Please wait 15 minutes and try again."]); return; }
  $u=Model::one("SELECT * FROM users WHERE email=? AND deleted_at IS NULL",[$email]);
  $ok=$u && ($u["status"]??"")=="active" && password_verify($pass,$u["password_hash"]??"");
  try{ Model::insert("login_attempts",["organisation_id"=>$u["organisation_id"]??null,"email"=>$email,"ip_address"=>$ip,"success"=>$ok?1:0,"attempted_at"=>now_sql()]); }catch(\Throwable $e){}
  if(!$ok){ $this->plain("auth/login",["error"=>"Invalid email or password, or your account is deactivated."]); return; }
  session_regenerate_id(true); $_SESSION["user_id"]=(int)$u["id"]; $_SESSION["_csrf"]=bin2hex(random_bytes(32));
  Model::update("users",$u["id"],["last_login_at"=>now_sql(),"failed_login_count"=>0]);
  AuthService::audit("login","users",$u["id"],"User logged in");
  redirect(!empty($u["must_change_password"])?"change-password":"dashboard");
 }
 public function logout(){ csrf_check(); AuthService::audit("logout","users",$_SESSION["user_id"]??null,"User logged out"); session_unset(); session_destroy(); redirect("login"); }
 public function changePasswordForm(){ AuthMiddleware::requireLogin(true); $this->view("auth/change-password",[]); }
 public function changePassword(){ $u=AuthMiddleware::requireLogin(true); csrf_check(); $new=$_POST["password"]??""; $conf=$_POST["password_confirmation"]??"";
  if(strlen($new)<10){ flash("error","Password must be at least 10 characters."); redirect("change-password"); }
  if($new!==$conf){ flash("error","Passwords do not match."); redirect("change-password"); }
  Model::update("users",$u["id"],["password_hash"=>password_hash($new,PASSWORD_DEFAULT),"must_change_password"=>0]);
  AuthService::audit("password_change","users",$u["id"],"Password changed"); flash("success","Password changed."); redirect("dashboard"); }
 public function forgotForm(){ $this->plain("auth/forgot",["sent"=>false]); }
 public function forgot(){ csrf_check(); $email=strtolower(trim($_POST["email"]??"")); $u=Model::one("SELECT * FROM users WHERE email=? AND deleted_at IS NULL AND status='active'",[$email]);
  if($u){ $token=bin2hex(random_bytes(32)); Model::insert("password_resets",["organisation_id"=>$u["organisation_id"],"user_id"=>$u["id"],"email"=>$email,"token_hash"=>hash("sha256",$token),"expires_at"=>date("Y-m-d H:i:s",time()+3600)]);
   $link=app_url("reset-password?token=".$token."&email=".urlencode($email));
   $sent=false; if(envv("MAIL_ENABLED","0")==="1"){ $sent=@mail($email,"Password reset — ".app_name(),"Reset your password (link valid 1 hour):\n".$link,"From: ".envv("MAIL_FROM","no-reply@example.com")); }
   if(!$sent){ @mkdir(base_path("storage/logs"),0775,true); file_put_contents(base_path("storage/logs/password-reset.log"),now_sql()." ".$email." ".$link."\n",FILE_APPEND); }
  }
  $this->plain("auth/forgot",["sent"=>true]); }
 public function resetForm(){ $this->plain("auth/reset",["token"=>$_GET["token"]??"","email"=>$_GET["email"]??"","error"=>null]); }
 public function reset(){ csrf_check(); $email=strtolower(trim($_POST["email"]??"")); $token=$_POST["token"]??""; $new=$_POST["password"]??"";
  $r=Model::one("SELECT * FROM password_resets WHERE email=? AND token_hash=? AND used_at IS NULL AND expires_at>? ORDER BY id DESC",[$email,hash("sha256",$token),now_sql()]);
  if(!$r||strlen($new)<10){ $this->plain("auth/reset",["token"=>$token,"email"=>$email,"error"=>"Invalid/expired link, or password under 10 characters."]); return; }
  Model::update("users",$r["user_id"],["password_hash"=>password_hash($new,PASSWORD_DEFAULT),"must_change_password"=>0]);
  Model::update("password_resets",$r["id"],["used_at"=>now_sql()]); flash("success","Password reset. Please log in."); redirect("login"); }
 public function adminResetLink($id){ AuthMiddleware::requirePermission("users.edit"); csrf_check(); $u=Model::find("users",(int)$id); if(!$u||!AuthService::canAccessRecord($u,"users")) abort(403,"Access denied");
  $token=bin2hex(random_bytes(32)); Model::insert("password_resets",["organisation_id"=>$u["organisation_id"],"user_id"=>$u["id"],"email"=>$u["email"],"token_hash"=>hash("sha256",$token),"expires_at"=>date("Y-m-d H:i:s",time()+3600)]);
  flash("success","One-time reset link (valid 1 hour, share privately): ".app_url("reset-password?token=".$token."&email=".urlencode($u["email"]))); redirect("users/".$id); }
}

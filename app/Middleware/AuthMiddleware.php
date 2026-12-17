<?php
namespace App\Middleware;
use App\Services\AuthService;
class AuthMiddleware{
 public static function requireLogin($allowPasswordChange=false){
  if(!is_file(base_path("storage/installed.lock")) && !str_contains($_SERVER["REQUEST_URI"]??"","/install")) redirect("install");
  $u=AuthService::user(); if(!$u) redirect("login");
  if(!empty($u["must_change_password"])&&!$allowPasswordChange) redirect("change-password");
  return $u;
 }
 public static function requirePermission($perm){ $u=self::requireLogin(); if(!AuthService::can($perm)) abort(403,"You do not have permission: ".$perm); return $u; }
}

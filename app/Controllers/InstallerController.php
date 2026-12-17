<?php
namespace App\Controllers;
use App\Services\InstallerService;
class InstallerController extends BaseController{
 public function form(){ if(is_file(base_path("storage/installed.lock"))) abort(403,"Installer is locked. The system is already installed. (Delete storage/installed.lock only to reinstall on an empty database.)"); $this->plain("install",["error"=>null]); }
 public function install(){ if(is_file(base_path("storage/installed.lock"))) abort(403,"Installer is locked."); csrf_check();
  $data=["app_name"=>trim($_POST["app_name"]??"Staff & Workforce Management"),"organisation_name"=>trim($_POST["organisation_name"]??""),"company_name"=>trim($_POST["company_name"]??""),"admin_name"=>trim($_POST["admin_name"]??""),"admin_email"=>strtolower(trim($_POST["admin_email"]??"")),"admin_password"=>$_POST["admin_password"]??"","primary_color"=>$_POST["primary_color"]??"#9a3f22","demo"=>!empty($_POST["demo"])];
  if(!$data["organisation_name"]||!$data["admin_name"]||!filter_var($data["admin_email"],FILTER_VALIDATE_EMAIL)||strlen($data["admin_password"])<10){ $this->plain("install",["error"=>"Please complete all fields. Admin password must be at least 10 characters."]); return; }
  try{ InstallerService::install($data); }catch(\Throwable $e){ $this->plain("install",["error"=>"Install failed: ".$e->getMessage()." Check DB settings in .env and that the database exists and is empty."]); return; }
  flash("success","Installed successfully. Log in — you will be asked to change the admin password."); redirect("login"); }
}

<?php
namespace App\Services;
use App\Models\Database; use App\Models\Model;
class InstallerService{
 public static function roleNames(){ return ["platform-super-admin"=>"Platform Super Admin","organisation-owner"=>"Organisation Owner","organisation-admin"=>"Organisation Admin","company-admin"=>"Company Admin","hr-manager"=>"HR Manager","operations-manager"=>"Operations Manager","branch-manager"=>"Branch Manager","department-manager"=>"Department Manager","payroll-manager"=>"Payroll Manager","finance-manager"=>"Finance Manager","supervisor"=>"Supervisor","employee"=>"Employee"]; }
 public static function createTables(){
  $schema=require base_path("config/schema.php"); $pdo=Database::pdo(); $driver=Database::driver();
  $fkmap=["company_id"=>"companies","branch_id"=>"branches","department_id"=>"departments","position_id"=>"positions","employee_id"=>"employees","user_id"=>"users","manager_id"=>"users","reporting_manager_id"=>"employees","role_id"=>"roles","permission_id"=>"permissions","shift_id"=>"shifts","attendance_id"=>"attendance_records","document_id"=>"employee_documents","template_id"=>"shift_templates","shift_assignment_id"=>"shift_assignments","requested_with_employee_id"=>"employees","period_id"=>"payroll_periods","run_id"=>"payroll_runs","payroll_item_id"=>"payroll_items","leave_type_id"=>"leave_types","leave_request_id"=>"leave_requests","vacancy_id"=>"job_vacancies","candidate_id"=>"candidates","application_id"=>"job_applications","interviewer_id"=>"users","reviewer_id"=>"users","course_id"=>"training_courses","client_id"=>"clients","workplace_id"=>"workplaces","site_manager_id"=>"users","task_id"=>"tasks","sender_id"=>"users","recipient_id"=>"users","category_id"=>"expense_categories","expense_id"=>"expenses","asset_id"=>"assets","created_by"=>"users","assigned_by"=>"users","assigned_to"=>"users","approved_by"=>"users","reviewed_by"=>"users","generated_by"=>"users","changed_by"=>"users","issued_by"=>"users","handled_by"=>"users","uploaded_by"=>"users","requested_by"=>"users","assigned_employee_id"=>"employees","organisation_id"=>"organisations","break_request_id"=>"break_requests"];
  if($driver==="mysql") $pdo->exec("SET FOREIGN_KEY_CHECKS=0");
  foreach($schema as $table=>$cols){
   $defs=[];
   foreach($cols as $c=>$ty){
    if($driver==="sqlite"){ $defs[]="`$c` ".($ty==="id"?"INTEGER PRIMARY KEY AUTOINCREMENT":($ty==="int"||$ty==="bool"||$ty==="bigint"?"INTEGER":($ty==="decimal"||$ty==="coord"?"REAL":"TEXT"))); }
    else { $map=["id"=>"BIGINT UNSIGNED NOT NULL AUTO_INCREMENT","bigint"=>"BIGINT UNSIGNED NULL","string"=>"VARCHAR(255) NULL","text"=>"TEXT NULL","int"=>"INT NULL","decimal"=>"DECIMAL(14,2) NULL","coord"=>"DECIMAL(11,8) NULL","date"=>"DATE NULL","datetime"=>"DATETIME NULL","time"=>"TIME NULL","bool"=>"TINYINT(1) NOT NULL DEFAULT 0"]; $defs[]="`$c` ".$map[$ty].(in_array($c,["created_at","updated_at"],true)?" NOT NULL":""); }
   }
   if($driver==="mysql"){ $defs[]="PRIMARY KEY (`id`)"; foreach(array_keys($cols) as $c){ if(isset($fkmap[$c])) $defs[]="KEY `idx_{$table}_{$c}` (`$c`)"; } $sql="CREATE TABLE IF NOT EXISTS `$table` (".implode(",",$defs).") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"; }
   else $sql="CREATE TABLE IF NOT EXISTS `$table` (".implode(",",$defs).")";
   $pdo->exec($sql);
  }
  if($driver==="mysql"){ foreach($schema as $table=>$cols){ foreach(array_keys($cols) as $c){ if(isset($fkmap[$c])&&isset($schema[$fkmap[$c]])){ try{ $pdo->exec("ALTER TABLE `$table` ADD CONSTRAINT `fk_{$table}_{$c}` FOREIGN KEY (`$c`) REFERENCES `".$fkmap[$c]."`(`id`) ON DELETE SET NULL ON UPDATE CASCADE"); }catch(\Throwable $e){} } } } $pdo->exec("SET FOREIGN_KEY_CHECKS=1"); }
  return count($schema);
 }
 public static function seedRolesPermissions($orgId){
  $modules=require base_path("config/modules.php"); $prefixes=[]; foreach($modules as $m) $prefixes[$m["permission"]]=true;
  $prefixes+=["organisations"=>true,"settings"=>true,"reports"=>true];
  $actions=["view","create","edit","delete","approve","reject","export","assign","verify","correct"];
  $permIds=[];
  foreach(array_keys($prefixes) as $pre){ foreach($actions as $act){ $slug=$pre.".".$act; $ex=Model::one("SELECT id FROM permissions WHERE slug=?",[$slug]); $permIds[$slug]=$ex?$ex["id"]:Model::insert("permissions",["name"=>labelize($pre)." ".labelize($act),"slug"=>$slug,"module"=>$pre,"action"=>$act]); } }
  $map=require base_path("config/permissions.php"); $roleIds=[];
  foreach(self::roleNames() as $slug=>$name){ $ex=Model::one("SELECT id FROM roles WHERE slug=? AND organisation_id=?",[$slug,$orgId]); $rid=$ex?$ex["id"]:Model::insert("roles",["organisation_id"=>$orgId,"name"=>$name,"slug"=>$slug,"is_system"=>1,"status"=>"active"]); $roleIds[$slug]=$rid;
   $rules=$map[$slug]??[]; $grant=[];
   foreach($rules as $pre=>$acts){ if($pre==="*"){ foreach(array_keys($permIds) as $s) $grant[]=$s; continue; } foreach($acts as $act){ if($act==="*"){ foreach($actions as $a) $grant[]=$pre.".".$a; } else $grant[]=$pre.".".$act; } }
   foreach(array_unique($grant) as $s){ if(isset($permIds[$s])){ $ex2=Model::one("SELECT id FROM role_permissions WHERE role_id=? AND permission_id=?",[$rid,$permIds[$s]]); if(!$ex2) Model::insert("role_permissions",["organisation_id"=>$orgId,"role_id"=>$rid,"permission_id"=>$permIds[$s]]); } }
  }
  return $roleIds;
 }
 public static function install($data){
  self::createTables();
  $existing=Model::one("SELECT id FROM organisations ORDER BY id LIMIT 1");
  if($existing) throw new \RuntimeException("Already installed. Installer is locked.");
  $orgId=Model::insert("organisations",["name"=>$data["organisation_name"],"email"=>$data["admin_email"],"logo_text"=>$data["app_name"],"primary_color"=>$data["primary_color"]??"#9a3f22","subscription_status"=>"active","status"=>"active"]);
  $roleIds=self::seedRolesPermissions($orgId);
  $adminId=Model::insert("users",["organisation_id"=>$orgId,"name"=>$data["admin_name"],"email"=>strtolower($data["admin_email"]),"password_hash"=>password_hash($data["admin_password"],PASSWORD_DEFAULT),"status"=>"active","must_change_password"=>1]);
  Model::insert("user_roles",["organisation_id"=>$orgId,"user_id"=>$adminId,"role_id"=>$roleIds["platform-super-admin"]]);
  Model::insert("user_roles",["organisation_id"=>$orgId,"user_id"=>$adminId,"role_id"=>$roleIds["organisation-owner"]]);
  foreach(["app_name"=>$data["app_name"],"logo_text"=>$data["app_name"],"primary_color"=>$data["primary_color"]??"#9a3f22"] as $k=>$v) Model::insert("system_settings",["organisation_id"=>$orgId,"setting_key"=>$k,"setting_value"=>$v]);
  $companyId=Model::insert("companies",["organisation_id"=>$orgId,"name"=>$data["company_name"]?:$data["organisation_name"],"email"=>$data["admin_email"],"status"=>"active"]);
  $branchId=Model::insert("branches",["organisation_id"=>$orgId,"company_id"=>$companyId,"name"=>"Head Office","code"=>"HO","status"=>"active"]);
  foreach(["Human Resources","Administration","Finance","Operations","IT","Sales","Customer Service","Warehouse","Hospitality"] as $d) Model::insert("departments",["organisation_id"=>$orgId,"company_id"=>$companyId,"branch_id"=>$branchId,"name"=>$d,"status"=>"active"]);
  foreach([["Annual Leave","AL",1,28],["Sick Leave","SL",1,10],["Emergency Leave","EL",0,3],["Unpaid Leave","UL",0,0],["Maternity / Paternity","MP",1,0],["Compassionate Leave","CL",1,3]] as $lt) Model::insert("leave_types",["organisation_id"=>$orgId,"company_id"=>$companyId,"name"=>$lt[0],"code"=>$lt[1],"is_paid"=>$lt[2],"default_days"=>$lt[3],"status"=>"active"]);
  if(!empty($data["demo"])) self::seedDemo($orgId,$roleIds);
  @mkdir(base_path("storage"),0775,true); file_put_contents(base_path("storage/installed.lock"),"Installed ".now_sql()."\nDelete this file only if you intentionally want to re-run the installer on an empty database.\n");
  return ["org"=>$orgId,"admin"=>$adminId,"company"=>$companyId];
 }
 public static function seedDemo($orgId,$roleIds){
  $mkCompany=function($name) use($orgId){ $cid=Model::insert("companies",["organisation_id"=>$orgId,"name"=>$name,"email"=>"hello@demo.example","status"=>"active"]);
   $bid=Model::insert("branches",["organisation_id"=>$orgId,"company_id"=>$cid,"name"=>$name." Main Branch","code"=>"MAIN","status"=>"active"]);
   $did=Model::insert("departments",["organisation_id"=>$orgId,"company_id"=>$cid,"branch_id"=>$bid,"name"=>"Operations","status"=>"active"]);
   $pid=Model::insert("positions",["organisation_id"=>$orgId,"company_id"=>$cid,"department_id"=>$did,"title"=>"Team Member","status"=>"active"]);
   $lt=Model::insert("leave_types",["organisation_id"=>$orgId,"company_id"=>$cid,"name"=>"Annual Leave","code"=>"AL","is_paid"=>1,"default_days"=>28,"status"=>"active"]);
   return [$cid,$bid,$did,$pid,$lt]; };
  [$ca,$ba,$da,$pa,$lta]=$mkCompany("Demo Company A"); [$cb,$bb,$db,$pb,$ltb]=$mkCompany("Demo Company B");
  // Demo branch A: 21 Frith Street, London W1D 4RN with geofenced clock in/out + demo manager break code 2468 (change/remove before live use).
  Model::update("branches",$ba,["name"=>"Demo Company A — 21 Frith Street","address"=>"21 Frith Street, London W1D 4RN, United Kingdom","latitude"=>51.51354,"longitude"=>-0.13114,"geofence_radius_m"=>120,"geofence_enabled"=>1,"break_code_hash"=>password_hash("2468",PASSWORD_DEFAULT)]);
  $mkEmp=function($cid,$bid,$did,$pid,$first,$last,$email,$rate) use($orgId){ $eid=Model::insert("employees",["organisation_id"=>$orgId,"company_id"=>$cid,"branch_id"=>$bid,"department_id"=>$did,"position_id"=>$pid,"employee_code"=>"DEMO-".strtoupper(substr(bin2hex(random_bytes(2)),0,4)),"first_name"=>$first,"last_name"=>$last,"email"=>$email,"phone"=>"07000000000","employment_status"=>"active","employee_type"=>"full_time","joining_date"=>date("Y-m-d",time()-86400*180),"status"=>"active"]);
   Model::insert("salary_structures",["organisation_id"=>$orgId,"employee_id"=>$eid,"company_id"=>$cid,"branch_id"=>$bid,"salary_type"=>"hourly","hourly_rate"=>$rate,"overtime_rate"=>round($rate*1.5,2),"effective_from"=>date("Y-m-d",time()-86400*180),"status"=>"active"]);
   Model::insert("employee_emergency_contacts",["organisation_id"=>$orgId,"employee_id"=>$eid,"company_id"=>$cid,"name"=>"Demo Contact","relationship"=>"Family","phone"=>"07000000001"]);
   return $eid; };
  $e1=$mkEmp($ca,$ba,$da,$pa,"Aisha","Demo","aisha@demo.example",13.50); $e2=$mkEmp($ca,$ba,$da,$pa,"Ben","Demo","ben@demo.example",12.71); $e3=$mkEmp($cb,$bb,$db,$pb,"Chloe","Demo","chloe@demo.example",14.00);
  $mkUser=function($name,$email,$role,$empId,$companyId,$branchId) use($orgId,$roleIds){ $uid=Model::insert("users",["organisation_id"=>$orgId,"employee_id"=>$empId,"name"=>$name,"email"=>$email,"password_hash"=>password_hash("DemoPass123!",PASSWORD_DEFAULT),"status"=>"active","must_change_password"=>1]);
   Model::insert("user_roles",["organisation_id"=>$orgId,"user_id"=>$uid,"role_id"=>$roleIds[$role]]);
   if($companyId) Model::insert("user_company_access",["organisation_id"=>$orgId,"user_id"=>$uid,"company_id"=>$companyId]);
   if($branchId) Model::insert("user_branch_access",["organisation_id"=>$orgId,"user_id"=>$uid,"branch_id"=>$branchId]);
   if($empId) Model::update("employees",$empId,["user_id"=>$uid]); return $uid; };
  $mkUser("Demo Manager A","manager@demo.example","company-admin",null,$ca,$ba);
  $mkUser("Aisha Demo","employee@demo.example","employee",$e1,$ca,$ba);
  $mkUser("Demo Manager B","manager-b@demo.example","company-admin",null,$cb,$bb);
  foreach([[$e1,$ca,$ba],[$e2,$ca,$ba],[$e3,$cb,$bb]] as [$eid,$cid,$bid]){ for($i=5;$i>=1;$i--){ $d=date("Y-m-d",time()-$i*86400); Model::insert("attendance_records",["organisation_id"=>$orgId,"employee_id"=>$eid,"company_id"=>$cid,"branch_id"=>$bid,"work_date"=>$d,"clock_in_at"=>$d." 09:00:00","clock_out_at"=>$d." 17:30:00","break_minutes"=>30,"worked_minutes"=>480,"overtime_minutes"=>0,"scheduled_minutes"=>480,"status"=>"approved","source"=>"manual"]); } }
  Model::insert("leave_balances",["organisation_id"=>$orgId,"employee_id"=>$e1,"company_id"=>$ca,"leave_type_id"=>$lta,"year"=>date("Y"),"entitled_days"=>28,"used_days"=>2,"remaining_days"=>26]);
  $shiftId=Model::insert("shifts",["organisation_id"=>$orgId,"company_id"=>$ca,"branch_id"=>$ba,"department_id"=>$da,"title"=>"Day Shift","shift_date"=>date("Y-m-d",time()+86400),"start_time"=>"09:00:00","end_time"=>"17:00:00","break_minutes"=>30,"required_staff"=>2,"status"=>"published"]);
  Model::insert("shift_assignments",["organisation_id"=>$orgId,"shift_id"=>$shiftId,"employee_id"=>$e1,"company_id"=>$ca,"branch_id"=>$ba,"status"=>"assigned"]);
  Model::insert("payroll_periods",["organisation_id"=>$orgId,"company_id"=>$ca,"name"=>"Demo ".date("F Y"),"start_date"=>date("Y-m-01"),"end_date"=>date("Y-m-t"),"pay_date"=>date("Y-m-t"),"status"=>"open"]);
  Model::insert("announcements",["organisation_id"=>$orgId,"company_id"=>$ca,"branch_id"=>$ba,"title"=>"Welcome to the demo","body"=>"This is demo data. Remove it from Settings before going live.","audience"=>"company","status"=>"published","published_at"=>now_sql()]);
  Model::insert("tasks",["organisation_id"=>$orgId,"company_id"=>$ca,"branch_id"=>$ba,"title"=>"Demo task: check rota","priority"=>"normal","status"=>"pending","due_date"=>date("Y-m-d",time()+86400*2),"assigned_employee_id"=>$e1]);
  Model::insert("clients",["organisation_id"=>$orgId,"company_id"=>$ca,"name"=>"Demo Client Ltd","status"=>"active"]);
 }
}

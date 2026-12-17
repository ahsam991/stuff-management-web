<?php
namespace App\Controllers;
use App\Models\Model; use App\Services\AuthService; use App\Middleware\AuthMiddleware;
class CrudController extends BaseController{
 protected function module($slug){ $m=require base_path("config/modules.php"); if(!isset($m[$slug])) abort(404,"Module not found"); return $m[$slug]; }
 public static function fkOptions($table){ [$scope,$sp]=AuthService::scopeSql($table); try{ $rows=Model::query("SELECT * FROM `$table` WHERE deleted_at IS NULL AND ($scope) ORDER BY id DESC LIMIT 500",$sp); }catch(\Throwable $e){ $rows=[]; }
  $out=[]; foreach($rows as $r){ $label=$r["name"]??$r["title"]??(isset($r["first_name"])?trim($r["first_name"]." ".($r["last_name"]??"")):null)??$r["email"]??$r["employee_code"]??$r["payslip_number"]??("#".$r["id"]); if($table==="shifts") $label=($r["shift_date"]??"")." ".($r["title"]??"")." ".($r["start_time"]??""); if($table==="payroll_periods") $label=($r["name"]??"")." (".($r["start_date"]??"")." to ".($r["end_date"]??"").")"; $out[$r["id"]]=$label." (#".$r["id"].")"; } return $out; }
 public static function fkLabel($table,$id){ if(!$id) return ""; $r=Model::find($table,(int)$id); if(!$r) return "#".$id; return $r["name"]??$r["title"]??(isset($r["first_name"])?trim($r["first_name"]." ".($r["last_name"]??"")):null)??$r["email"]??("#".$r["id"]); }
 protected function readOnly($slug){ return in_array($slug,["audit-log"],true); }
 protected function guardSlug($slug){ if(AuthService::isEmployeeOnly()&&!in_array($slug,AuthService::employeeAllowedSlugs(),true)) abort(403,"This section is for managers/admins. Your own records are on your dashboard."); }
 public function index($slug){ $mod=$this->module($slug); $this->guardSlug($slug); AuthMiddleware::requirePermission($mod["permission"].".view");
  $table=$mod["table"]; [$scope,$params]=AuthService::scopeSql($table); $where=["deleted_at IS NULL","($scope)"];
  $q=trim($_GET["q"]??"");
  if($q!==""){ $cols=Model::tableColumns($table); $likes=[]; foreach($cols as $c){ if(preg_match("/name|title|email|phone|code|status|subject|category|slug|employee_code/",$c)){ $likes[]="`$c` LIKE ?"; $params[]="%".$q."%"; } } if($likes) $where[]="(".implode(" OR ",$likes).")"; }
  foreach($mod["fields"] as $f){ if($f["type"]==="fk"&&!empty($_GET[$f["name"]])){ $where[]="`".$f["name"]."`=?"; $params[]=(int)$_GET[$f["name"]]; } if($f["name"]==="status"&&!empty($_GET["status"])){ $where[]="status=?"; $params[]=$_GET["status"]; } }
  if(!empty($_GET["from"])&&in_array("created_at",Model::tableColumns($table),true)){ $where[]="created_at>=?"; $params[]=$_GET["from"]." 00:00:00"; }
  if(!empty($_GET["to"])){ $where[]="created_at<=?"; $params[]=$_GET["to"]." 23:59:59"; }
  $page=max(1,(int)($_GET["page"]??1)); $per=20; $offset=($page-1)*$per;
  $total=(int)Model::scalar("SELECT COUNT(*) FROM `$table` WHERE ".implode(" AND ",$where),$params);
  $rows=Model::query("SELECT * FROM `$table` WHERE ".implode(" AND ",$where)." ORDER BY id DESC LIMIT $per OFFSET $offset",$params);
  if(($_GET["export"]??"")==="csv"){ if(!AuthService::can($mod["permission"].".export")&&!AuthService::can($mod["permission"].".view")) abort(403,"No export permission");
    header("Content-Type: text/csv"); header("Content-Disposition: attachment; filename=".$slug.".csv"); $out=fopen("php://output","w"); $all=Model::query("SELECT * FROM `$table` WHERE ".implode(" AND ",$where)." ORDER BY id DESC LIMIT 5000",$params); if($all){ fputcsv($out,array_keys($all[0])); foreach($all as $r) fputcsv($out,$r); } fclose($out); exit; }
  $expiring=[]; if($slug==="documents"){ [$s2,$p2]=AuthService::scopeSql($table); $expiring=Model::query("SELECT * FROM employee_documents WHERE deleted_at IS NULL AND expiry_date IS NOT NULL AND expiry_date<=? AND ($s2) ORDER BY expiry_date LIMIT 20",array_merge([date("Y-m-d",time()+2592000)],$p2)); }
  $this->view("crud/list",["slug"=>$slug,"mod"=>$mod,"rows"=>$rows,"total"=>$total,"page"=>$page,"per"=>$per,"q"=>$q,"expiring"=>$expiring]);
 }
 public function create($slug){ $mod=$this->module($slug); $this->guardSlug($slug); if($this->readOnly($slug)) abort(403,"Read only"); AuthMiddleware::requirePermission($mod["permission"].".create"); $this->view("crud/form",["slug"=>$slug,"mod"=>$mod,"row"=>null]); }
 public function show($slug,$id){ $mod=$this->module($slug); $this->guardSlug($slug); AuthMiddleware::requirePermission($mod["permission"].".view"); $row=Model::find($mod["table"],(int)$id); if(!$row) abort(404,"Record not found"); if(!AuthService::canAccessRecord($row,$mod["table"])) abort(403,"You cannot access this record (different company/branch or not yours).");
  $extra=[]; if($slug==="employees"){ $extra["documents"]=Model::query("SELECT * FROM employee_documents WHERE employee_id=? AND deleted_at IS NULL ORDER BY id DESC LIMIT 20",[$id]); $extra["attendance"]=Model::query("SELECT * FROM attendance_records WHERE employee_id=? AND deleted_at IS NULL ORDER BY work_date DESC LIMIT 20",[$id]); $extra["leave"]=Model::query("SELECT * FROM leave_requests WHERE employee_id=? AND deleted_at IS NULL ORDER BY id DESC LIMIT 20",[$id]); }
  if($slug==="payroll-runs"){ $extra["items"]=Model::query("SELECT pi.*,e.first_name,e.last_name FROM payroll_items pi LEFT JOIN employees e ON e.id=pi.employee_id WHERE pi.run_id=? AND pi.deleted_at IS NULL ORDER BY pi.id",[$id]); }
  if($slug==="users"){ $extra["roles"]=Model::query("SELECT r.* FROM roles r JOIN user_roles ur ON ur.role_id=r.id WHERE ur.user_id=?",[$id]); $extra["companies"]=Model::query("SELECT c.* FROM companies c JOIN user_company_access a ON a.company_id=c.id WHERE a.user_id=? AND a.deleted_at IS NULL",[$id]); $extra["branches"]=Model::query("SELECT b.* FROM branches b JOIN user_branch_access a ON a.branch_id=b.id WHERE a.user_id=? AND a.deleted_at IS NULL",[$id]); $extra["allRoles"]=Model::query("SELECT * FROM roles WHERE deleted_at IS NULL ORDER BY id"); [$s,$p]=AuthService::scopeSql("companies"); $extra["allCompanies"]=Model::query("SELECT * FROM companies WHERE deleted_at IS NULL AND ($s) ORDER BY name",$p); [$s,$p]=AuthService::scopeSql("branches"); $extra["allBranches"]=Model::query("SELECT * FROM branches WHERE deleted_at IS NULL AND ($s) ORDER BY name",$p); }
  if($slug==="roles"){ $extra["permissions"]=Model::query("SELECT p.* FROM permissions p JOIN role_permissions rp ON rp.permission_id=p.id WHERE rp.role_id=? ORDER BY p.slug",[$id]); $extra["allPermissions"]=Model::query("SELECT * FROM permissions ORDER BY slug"); }
  $this->view("crud/show",["slug"=>$slug,"mod"=>$mod,"row"=>$row,"extra"=>$extra]);
 }
 public function edit($slug,$id){ $mod=$this->module($slug); $this->guardSlug($slug); if($this->readOnly($slug)) abort(403,"Read only"); AuthMiddleware::requirePermission($mod["permission"].".edit"); $row=Model::find($mod["table"],(int)$id); if(!$row) abort(404,"Not found"); if(!AuthService::canAccessRecord($row,$mod["table"])) abort(403,"Access denied"); $this->view("crud/form",["slug"=>$slug,"mod"=>$mod,"row"=>$row]); }
 protected function collect($slug,$mod,$existing=null){
  $u=AuthService::user(); $data=[]; $errors=[];
  foreach($mod["fields"] as $f){ $n=$f["name"]; if($f["type"]==="file") continue; if($n==="password"){ if(!empty($_POST["password"])) $data["password_hash"]=password_hash($_POST["password"],PASSWORD_DEFAULT); elseif(!$existing) $errors[]="Password is required for a new user."; continue; }
   $v=$_POST[$n]??null; if($f["type"]==="checkbox") $v=!empty($_POST[$n])?1:0;
   if($f["required"]&&($v===null||$v==="")) $errors[]=labelize($n)." is required.";
   if($v==="" ) $v=null;
   if(in_array($f["type"],["number","money"],true)&&$v!==null) $v=is_numeric($v)?$v:null;
   if($f["type"]==="fk"&&$v!==null){ $v=(int)$v; $target=Model::find($f["options"],$v); if(!$target) $errors[]=labelize($n)." not found."; elseif(!AuthService::canAccessRecord($target,$f["options"])&&$f["options"]!=="organisations") $errors[]="You cannot select a ".labelize($n)." from another company/branch."; }
   if($f["type"]==="datetime"&&$v) $v=str_replace("T"," ",$v).(strlen($v)===16?":00":"");
   $data[$n]=$v;
  }
  // tenant scoping: never trust posted organisation_id
  $cols=Model::tableColumns($mod["table"]);
  if(in_array("organisation_id",$cols,true)){ $data["organisation_id"]=AuthService::isSuper($u)?($existing["organisation_id"]??($_POST["organisation_id"]??$u["organisation_id"])): $u["organisation_id"]; if($slug==="companies"&&AuthService::isSuper($u)&&!empty($_POST["organisation_id"])) $data["organisation_id"]=(int)$_POST["organisation_id"]; }
  if($slug==="messages"){ $data["sender_id"]=$u["id"]; $data["is_read"]=0; }
  if($slug==="tasks"&&empty($existing)) $data["created_by"]=$u["id"];
  if($slug==="announcements"&&empty($existing)){ $data["created_by"]=$u["id"]; if(($data["status"]??"")==="published"&&empty($data["published_at"])) $data["published_at"]=now_sql(); }
  if($slug==="employees"&&empty($data["employee_code"])){ $data["employee_code"]="EMP-".strtoupper(substr(bin2hex(random_bytes(3)),0,6)); }
  if($slug==="leave-requests"){ if(!empty($data["start_date"])&&!empty($data["end_date"])){ $days=(strtotime($data["end_date"])-strtotime($data["start_date"]))/86400+1; if($days<1) $errors[]="End date must be after start date."; if(empty($data["days"])) $data["days"]=$days; } if(!$existing) $data["status"]="pending"; }
  if($slug==="attendance"){ $data=$this->calcAttendance($data,$existing); }
  if($slug==="payroll-items"){ $data=$this->calcPayrollItem($data); }
  if(in_array($slug,["branches","workplaces"],true)){
   if(($data["latitude"]??null)!==null&&((float)$data["latitude"]<-90||(float)$data["latitude"]>90)) $errors[]="Latitude must be between -90 and 90.";
   if(($data["longitude"]??null)!==null&&((float)$data["longitude"]<-180||(float)$data["longitude"]>180)) $errors[]="Longitude must be between -180 and 180.";
   if(!empty($data["geofence_enabled"])&&(($data["latitude"]??null)===null||($data["longitude"]??null)===null)) $errors[]="Set latitude and longitude before turning the geofence on.";
   if(($data["geofence_radius_m"]??null)!==null) $data["geofence_radius_m"]=max(25,min(1000,(int)$data["geofence_radius_m"]));
   elseif(!empty($data["geofence_enabled"])) $data["geofence_radius_m"]=120;
  }
  if($slug==="users"&&!empty($data["email"])){ $data["email"]=strtolower(trim($data["email"])); $dup=Model::one("SELECT id FROM users WHERE email=? AND deleted_at IS NULL AND id<>?",[$data["email"],$existing["id"]??0]); if($dup) $errors[]="A user with this email already exists."; }
  return [$data,$errors];
 }
 public function calcAttendance($data,$existing=null){ $in=$data["clock_in_at"]??($existing["clock_in_at"]??null); $out=$data["clock_out_at"]??($existing["clock_out_at"]??null); $br=(int)($data["break_minutes"]??($existing["break_minutes"]??0)); $sched=(int)($data["scheduled_minutes"]??($existing["scheduled_minutes"]??480)); if(!$sched) $sched=480; $data["scheduled_minutes"]=$sched;
  if($in&&$out){ $worked=max(0,(int)((strtotime($out)-strtotime($in))/60)-$br); $data["worked_minutes"]=$worked; $data["overtime_minutes"]=max(0,$worked-$sched); }
  if(!empty($data["shift_id"])){ $sh=Model::find("shifts",(int)$data["shift_id"]); if($sh&&$in) $data["is_late"]=strtotime($in)>strtotime($sh["shift_date"]." ".$sh["start_time"])+300?1:0; }
  return $data; }
 public function calcPayrollItem($data){ $reg=(int)($data["regular_minutes"]??0); $ot=(int)($data["overtime_minutes"]??0); $hr=(float)($data["hourly_rate"]??0); $otr=(float)($data["overtime_rate"]??0); if(!$otr) $otr=$hr*1.5; $data["overtime_rate"]=$otr;
  $data["regular_pay"]=round($reg/60*$hr,2); $data["overtime_pay"]=round($ot/60*$otr,2);
  $data["gross_pay"]=round($data["regular_pay"]+$data["overtime_pay"]+(float)($data["bonus"]??0)+(float)($data["commission"]??0)+(float)($data["holiday_pay"]??0),2);
  $data["net_pay"]=round($data["gross_pay"]-(float)($data["tax_amount"]??0)-(float)($data["ni_amount"]??0)-(float)($data["other_deductions"]??0)-(float)($data["advance_deduction"]??0),2); return $data; }
 protected function handleUpload($slug,&$data){
  $field=$slug==="expenses"?"receipt":"file"; if(empty($_FILES[$field])||($_FILES[$field]["error"]??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE) return null;
  $file=$_FILES[$field]; if($file["error"]!==UPLOAD_ERR_OK) return "Upload failed.";
  if($file["size"]>10*1024*1024) return "File too large (max 10 MB).";
  $ext=strtolower(pathinfo($file["name"],PATHINFO_EXTENSION)); $allowed=["pdf","jpg","jpeg","png","gif","webp","doc","docx","xls","xlsx","csv","txt"];
  if(!in_array($ext,$allowed,true)) return "File type not allowed. Allowed: ".implode(", ",$allowed);
  $mime=mime_content_type($file["tmp_name"])?:($file["type"]??"application/octet-stream");
  $dir=base_path("storage/".($slug==="expenses"?"expenses":"documents")); @mkdir($dir,0775,true);
  $stored=bin2hex(random_bytes(16)).".".$ext; if(!move_uploaded_file($file["tmp_name"],$dir."/".$stored)) return "Could not store uploaded file.";
  if($slug==="documents"){ $data["original_name"]=$file["name"]; $data["stored_path"]="documents/".$stored; $data["mime_type"]=$mime; $data["file_size"]=$file["size"]; }
  if($slug==="expenses"){ $data["receipt_path"]="expenses/".$stored; }
  return null;
 }
 protected function checkShiftConflict($data,$existingId=null){
  $shift=Model::find("shifts",(int)($data["shift_id"]??0)); if(!$shift) return null;
  $rows=Model::query("SELECT sa.id,s.title,s.start_time,s.end_time FROM shift_assignments sa JOIN shifts s ON s.id=sa.shift_id WHERE sa.employee_id=? AND sa.deleted_at IS NULL AND sa.status<>'cancelled' AND s.shift_date=? AND sa.id<>?",[$data["employee_id"],$shift["shift_date"],$existingId??0]);
  foreach($rows as $r){ if($shift["start_time"]<$r["end_time"]&&$r["start_time"]<$shift["end_time"]) return "Shift conflict: employee already assigned to '".$r["title"]."' (".$r["start_time"]."-".$r["end_time"].") on ".$shift["shift_date"]."."; }
  return null;
 }
 public function store($slug){ $mod=$this->module($slug); $this->guardSlug($slug); AuthMiddleware::requirePermission($mod["permission"].".create"); csrf_check();
  [$data,$errors]=$this->collect($slug,$mod);
  if($slug==="shift-assignments"&&!$errors){ $c=$this->checkShiftConflict($data); if($c) $errors[]=$c; }
  if($slug==="payroll-runs"&&!$errors){ $dup=Model::one("SELECT id FROM payroll_runs WHERE period_id=? AND company_id=? AND status<>'cancelled' AND deleted_at IS NULL",[$data["period_id"],$data["company_id"]]); if($dup) $errors[]="A payroll run already exists for this period and company. Cancel it first (controlled action) before creating another."; }
  $upErr=$this->handleUpload($slug,$data); if($upErr) $errors[]=$upErr;
  if($errors){ $_SESSION["_old"]=$_POST; foreach($errors as $e) flash("error",$e); redirect($slug."/create"); }
  $id=Model::insert($mod["table"],$data); AuthService::audit("create",$mod["table"],$id,$mod["label"]." created");
  if($slug==="messages"){ AuthService::notify($data["recipient_id"],$data["organisation_id"]??null,"New message: ".($data["subject"]??""),"",$slug."/".$id,"message"); }
  if($slug==="announcements"&&($data["status"]??"")==="published"){ $users=Model::query("SELECT id FROM users WHERE organisation_id=? AND status='active' AND deleted_at IS NULL LIMIT 500",[$data["organisation_id"]]); foreach($users as $usr) AuthService::notify($usr["id"],$data["organisation_id"],"Announcement: ".$data["title"],"","announcements/".$id,"announcement"); }
  if($slug==="tasks"&&!empty($data["assigned_employee_id"])){ $emp=Model::find("employees",(int)$data["assigned_employee_id"]); if($emp&&!empty($emp["user_id"])) AuthService::notify($emp["user_id"],$data["organisation_id"],"Task assigned: ".$data["title"],"","tasks/".$id,"task"); }
  flash("success",$mod["label"]." record created."); redirect($slug."/".$id);
 }
 public function update($slug,$id){ $mod=$this->module($slug); $this->guardSlug($slug); AuthMiddleware::requirePermission($mod["permission"].".edit"); csrf_check(); $row=Model::find($mod["table"],(int)$id); if(!$row) abort(404,"Not found"); if(!AuthService::canAccessRecord($row,$mod["table"])) abort(403,"Access denied");
  [$data,$errors]=$this->collect($slug,$mod,$row);
  if($slug==="shift-assignments"&&!$errors){ $c=$this->checkShiftConflict($data,(int)$id); if($c) $errors[]=$c; }
  $upErr=$this->handleUpload($slug,$data); if($upErr) $errors[]=$upErr;
  if($errors){ $_SESSION["_old"]=$_POST; foreach($errors as $e) flash("error",$e); redirect($slug."/".$id."/edit"); }
  Model::update($mod["table"],(int)$id,$data); AuthService::audit("update",$mod["table"],(int)$id,$mod["label"]." updated"); flash("success","Saved."); redirect($slug."/".$id);
 }
 public function destroy($slug,$id){ $mod=$this->module($slug); $this->guardSlug($slug); if($this->readOnly($slug)) abort(403,"Read only"); AuthMiddleware::requirePermission($mod["permission"].".delete"); csrf_check(); $row=Model::find($mod["table"],(int)$id); if(!$row) abort(404,"Not found"); if(!AuthService::canAccessRecord($row,$mod["table"])) abort(403,"Access denied");
  Model::softDelete($mod["table"],(int)$id); AuthService::audit("delete",$mod["table"],(int)$id,$mod["label"]." deleted"); flash("success","Deleted."); redirect($slug);
 }
}

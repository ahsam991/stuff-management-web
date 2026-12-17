<?php
namespace App\Controllers;
use App\Models\Model; use App\Services\AuthService; use App\Middleware\AuthMiddleware;
class WorkforceController extends BaseController{
 // --- Geofence helper: returns [lat,lng,accuracy,distance] or redirects with a clear error ---
 protected function geoCheck($emp,$label){
  $branch=!empty($emp["branch_id"])?Model::find("branches",(int)$emp["branch_id"]):null;
  $lat=$_POST["gps_latitude"]??null; $lng=$_POST["gps_longitude"]??null; $acc=$_POST["gps_accuracy"]??null;
  $lat=is_numeric($lat)?(float)$lat:null; $lng=is_numeric($lng)?(float)$lng:null; $acc=is_numeric($acc)?(float)$acc:null;
  if($branch&&!empty($branch["geofence_enabled"])&&$branch["latitude"]!==null&&$branch["longitude"]!==null){
   $radius=max(25,min(1000,(int)($branch["geofence_radius_m"]?:120)));
   if($lat===null||$lng===null||$lat<-90||$lat>90||$lng<-180||$lng>180){ flash("error",$label." blocked: location is required at ".($branch["name"]??"your branch").". Tap “Check my location”, allow location access (HTTPS required), then try again."); redirect("dashboard"); }
   $dist=haversine_m($lat,$lng,(float)$branch["latitude"],(float)$branch["longitude"]);
   if($dist>$radius){ AuthService::audit("geofence_block","attendance_records",null,$label." blocked: ".$dist."m from branch (allowed ".$radius."m)"); flash("error",$label." blocked: you are ".$dist." m from ".($branch["address"]?:$branch["name"])." — allowed radius is ".$radius." m. Move closer and try again."); redirect("dashboard"); }
   return [$lat,$lng,$acc,$dist,$branch];
  }
  return [$lat,$lng,$acc,null,$branch];
 }
 protected function notifyManagers($emp,$title,$body,$link){
  try{ $rows=Model::query("SELECT DISTINCT u.id FROM users u JOIN user_roles ur ON ur.user_id=u.id JOIN roles r ON r.id=ur.role_id WHERE u.organisation_id=? AND u.status='active' AND u.deleted_at IS NULL AND r.slug IN ('platform-super-admin','organisation-owner','organisation-admin','company-admin','operations-manager','branch-manager','department-manager','supervisor')",[$emp["organisation_id"]]);
   foreach($rows as $r){ $ca=AuthService::companyAccess(Model::find("users",(int)$r["id"])); if($ca!==null&&count($ca)>0&&!in_array((int)$emp["company_id"],$ca,true)) continue; AuthService::notify($r["id"],$emp["organisation_id"],$title,$body,$link,"break"); } }catch(\Throwable $e){}
 }
 // Attendance clock in/out/breaks (geofenced; breaks need manager approval or manager code)
 public function clock(){ $u=AuthMiddleware::requireLogin(); csrf_check();
  $action=$_POST["action"]??""; $employeeId=(int)($_POST["employee_id"]??($u["employee_id"]??0));
  if(!$employeeId){ flash("error","No employee profile linked to your account. Ask an admin to link one, or select an employee."); redirect("attendance"); }
  $emp=Model::find("employees",$employeeId); if(!$emp||!AuthService::canAccessRecord($emp,"employees")) abort(403,"Access denied");
  if(!AuthService::can("attendance.create")&&!AuthService::can("attendance.view")) abort(403,"No attendance permission");
  $today=date("Y-m-d"); $rec=Model::one("SELECT * FROM attendance_records WHERE employee_id=? AND work_date=? AND deleted_at IS NULL ORDER BY id DESC",[$employeeId,$today]);
  $now=now_sql(); $empName=trim($emp["first_name"]." ".$emp["last_name"]);
  if($action==="clock_in"){ if($rec&&empty($rec["clock_out_at"])){ flash("error","Already clocked in today."); redirect("dashboard"); }
   [$lat,$lng,$acc,$dist]= $this->geoCheck($emp,"Clock in");
   $shift=Model::one("SELECT s.* FROM shifts s JOIN shift_assignments sa ON sa.shift_id=s.id WHERE sa.employee_id=? AND s.shift_date=? AND sa.deleted_at IS NULL ORDER BY s.start_time LIMIT 1",[$employeeId,$today]);
   $sched=480; $late=0; if($shift){ $sched=max(0,(int)((strtotime($shift["end_time"])-strtotime($shift["start_time"]))/60)-(int)$shift["break_minutes"]); $late=strtotime($now)>strtotime($today." ".$shift["start_time"])+300?1:0; }
   $id=Model::insert("attendance_records",["organisation_id"=>$emp["organisation_id"],"employee_id"=>$employeeId,"company_id"=>$emp["company_id"],"branch_id"=>$emp["branch_id"],"shift_id"=>$shift["id"]??null,"work_date"=>$today,"clock_in_at"=>$now,"break_minutes"=>0,"scheduled_minutes"=>$sched,"is_late"=>$late,"status"=>$late?"late":"present","source"=>"web","gps_latitude"=>$lat,"gps_longitude"=>$lng,"gps_accuracy_m"=>$acc,"clock_in_distance_m"=>$dist]);
   AuthService::audit("clock_in","attendance_records",$id,"Clock in".($dist!==null?" (".$dist."m from branch)":"")); flash("success","Clocked in at ".date("H:i").($late?" (late)":"").($dist!==null?" · ".$dist." m from branch ✓":"")); }
  elseif($action==="break_request"){
   if(!$rec||$rec["clock_out_at"]){ flash("error","Clock in first, then request a break."); redirect("dashboard"); }
   $open=Model::one("SELECT id FROM attendance_breaks WHERE attendance_id=? AND break_end_at IS NULL AND deleted_at IS NULL",[$rec["id"]]);
   if($open){ flash("error","You are already on a break."); redirect("dashboard"); }
   $existing=Model::one("SELECT * FROM break_requests WHERE employee_id=? AND attendance_id=? AND status IN ('pending','approved') AND deleted_at IS NULL ORDER BY id DESC",[$employeeId,$rec["id"]]);
   if($existing){ flash("error",$existing["status"]==="approved"?"Your break is already approved — tap Start break.":"You already have a break request waiting for your manager."); redirect("dashboard"); }
   $mins=max(5,min(240,(int)($_POST["requested_minutes"]??30)));
   $id=Model::insert("break_requests",["organisation_id"=>$emp["organisation_id"],"employee_id"=>$employeeId,"company_id"=>$emp["company_id"],"branch_id"=>$emp["branch_id"],"attendance_id"=>$rec["id"],"reason"=>trim($_POST["reason"]??"")?:null,"requested_minutes"=>$mins,"status"=>"pending","requested_at"=>$now]);
   $this->notifyManagers($emp,"Break request: ".$empName,$empName." requested a ".$mins."-minute break.","break-requests/".$id);
   AuthService::audit("break_request","break_requests",$id,"Break requested (".$mins."m)"); flash("success","Break request sent to your manager. Your break starts only after approval — or use the manager code."); }
  elseif($action==="break_start"){
   if(!$rec||$rec["clock_out_at"]){ flash("error","Clock in first."); redirect("dashboard"); }
   $open=Model::one("SELECT id FROM attendance_breaks WHERE attendance_id=? AND break_end_at IS NULL AND deleted_at IS NULL",[$rec["id"]]);
   if($open){ flash("error","You are already on a break."); redirect("dashboard"); }
   $req=Model::one("SELECT * FROM break_requests WHERE employee_id=? AND attendance_id=? AND status='approved' AND deleted_at IS NULL ORDER BY id DESC",[$employeeId,$rec["id"]]);
   if(!$req){ flash("error","Break not approved yet. Ask your manager to approve your break request, or enter the manager code."); redirect("dashboard"); }
   Model::insert("attendance_breaks",["organisation_id"=>$emp["organisation_id"],"attendance_id"=>$rec["id"],"employee_id"=>$employeeId,"company_id"=>$emp["company_id"],"branch_id"=>$emp["branch_id"],"break_request_id"=>$req["id"],"break_start_at"=>$now,"is_paid"=>0,"approved_via"=>"manager_approval","approved_by"=>$req["reviewed_by"]]);
   Model::update("break_requests",$req["id"],["status"=>"started","break_started_at"=>$now]);
   AuthService::audit("break_start","break_requests",$req["id"],"Break started (manager approved)"); flash("success","Break started at ".date("H:i").". Enjoy your break."); }
  elseif($action==="break_code"){
   if(!$rec||$rec["clock_out_at"]){ flash("error","Clock in first."); redirect("dashboard"); }
   $open=Model::one("SELECT id FROM attendance_breaks WHERE attendance_id=? AND break_end_at IS NULL AND deleted_at IS NULL",[$rec["id"]]);
   if($open){ flash("error","You are already on a break."); redirect("dashboard"); }
   $branch=!empty($emp["branch_id"])?Model::find("branches",(int)$emp["branch_id"]):null;
   if(!$branch||empty($branch["break_code_hash"])){ flash("error","No manager break code is set for your branch. Request a break from your manager instead."); redirect("dashboard"); }
   $lockKey="break_code_lock_".$employeeId; $failKey="break_code_fails_".$employeeId;
   if(!empty($_SESSION[$lockKey])&&$_SESSION[$lockKey]>time()){ flash("error","Too many wrong codes. Try again in ".ceil(($_SESSION[$lockKey]-time())/60)." minute(s), or ask your manager to approve your break."); redirect("dashboard"); }
   $code=trim($_POST["manager_code"]??"");
   if($code===""||!password_verify($code,$branch["break_code_hash"])){
    $_SESSION[$failKey]=($_SESSION[$failKey]??0)+1;
    AuthService::audit("break_code_failed","branches",$branch["id"],"Wrong manager break code entered by ".$empName);
    if($_SESSION[$failKey]>=5){ $_SESSION[$lockKey]=time()+600; $_SESSION[$failKey]=0; flash("error","Wrong code. Break code locked for 10 minutes after 5 failed attempts."); }
    else flash("error","Wrong manager code. Break not started. (".(5-$_SESSION[$failKey])." attempt(s) left)");
    redirect("dashboard"); }
   unset($_SESSION[$failKey],$_SESSION[$lockKey]);
   $reqId=Model::insert("break_requests",["organisation_id"=>$emp["organisation_id"],"employee_id"=>$employeeId,"company_id"=>$emp["company_id"],"branch_id"=>$emp["branch_id"],"attendance_id"=>$rec["id"],"requested_minutes"=>max(5,min(240,(int)($_POST["requested_minutes"]??30))),"status"=>"started","requested_at"=>$now,"reviewed_at"=>$now,"review_notes"=>"Approved via manager code","break_started_at"=>$now]);
   Model::insert("attendance_breaks",["organisation_id"=>$emp["organisation_id"],"attendance_id"=>$rec["id"],"employee_id"=>$employeeId,"company_id"=>$emp["company_id"],"branch_id"=>$emp["branch_id"],"break_request_id"=>$reqId,"break_start_at"=>$now,"is_paid"=>0,"approved_via"=>"manager_code"]);
   AuthService::audit("break_start_code","break_requests",$reqId,"Break started via manager code by ".$empName);
   flash("success","Manager code accepted — break started at ".date("H:i")."."); }
  elseif($action==="break_end"){ if(!$rec){ flash("error","No attendance record today."); redirect("dashboard"); } $br=Model::one("SELECT * FROM attendance_breaks WHERE attendance_id=? AND break_end_at IS NULL ORDER BY id DESC",[$rec["id"]]);
   if($br){ $mins=max(0,(int)round((strtotime($now)-strtotime($br["break_start_at"]))/60)); Model::update("attendance_breaks",$br["id"],["break_end_at"=>$now,"minutes"=>$mins]); Model::update("attendance_records",$rec["id"],["break_minutes"=>(int)$rec["break_minutes"]+($br["is_paid"]?0:$mins)]);
    if(!empty($br["break_request_id"])) Model::update("break_requests",(int)$br["break_request_id"],["status"=>"completed","break_ended_at"=>$now]);
    AuthService::audit("break_end","attendance_breaks",$br["id"],"Break ended (".$mins."m)"); flash("success","Break ended. Break time: ".minutes_label($mins)."."); }
   else flash("error","No open break to end."); }
  elseif($action==="clock_out"){ if(!$rec||$rec["clock_out_at"]){ flash("error","No open clock-in today."); redirect("dashboard"); }
   $open=Model::one("SELECT id FROM attendance_breaks WHERE attendance_id=? AND break_end_at IS NULL AND deleted_at IS NULL",[$rec["id"]]);
   if($open){ flash("error","End your break first, then clock out."); redirect("dashboard"); }
   [$lat,$lng,$acc,$dist]=$this->geoCheck($emp,"Clock out");
   Model::query("UPDATE break_requests SET status='expired',updated_at=? WHERE attendance_id=? AND status IN ('pending','approved') AND deleted_at IS NULL",[$now,$rec["id"]]);
   $worked=max(0,(int)((strtotime($now)-strtotime($rec["clock_in_at"]))/60)-(int)$rec["break_minutes"]); $sched=(int)$rec["scheduled_minutes"]?:480;
   Model::update("attendance_records",$rec["id"],["clock_out_at"=>$now,"worked_minutes"=>$worked,"overtime_minutes"=>max(0,$worked-$sched),"status"=>"pending","clock_out_latitude"=>$lat,"clock_out_longitude"=>$lng,"clock_out_accuracy_m"=>$acc,"clock_out_distance_m"=>$dist]);
   AuthService::audit("clock_out","attendance_records",$rec["id"],"Clock out, worked ".minutes_label($worked).($dist!==null?" (".$dist."m from branch)":"")); flash("success","Clocked out at ".date("H:i").". Worked ".minutes_label($worked).", overtime ".minutes_label(max(0,$worked-$sched)).". Awaiting approval."); }
  redirect("dashboard");
 }
 public function approveBreak($id){ $u=AuthMiddleware::requirePermission("attendance.approve"); csrf_check(); $r=Model::find("break_requests",(int)$id); if(!$r||!AuthService::canAccessRecord($r,"break_requests")) abort(403,"Access denied");
  if(!empty($u["employee_id"])&&(int)$u["employee_id"]===(int)$r["employee_id"]) abort(403,"You cannot approve your own break request.");
  if($r["status"]!=="pending"){ flash("error","This break request is already ".$r["status"]."."); redirect("break-requests/".$id); }
  $decision=$_POST["decision"]??"approved"; if(!in_array($decision,["approved","rejected"],true)) $decision="approved";
  Model::update("break_requests",(int)$id,["status"=>$decision,"reviewed_by"=>$u["id"],"reviewed_at"=>now_sql(),"review_notes"=>$_POST["review_notes"]??null]);
  $emp=Model::find("employees",(int)$r["employee_id"]); if($emp&&!empty($emp["user_id"])) AuthService::notify($emp["user_id"],$r["organisation_id"],"Break ".$decision,$decision==="approved"?"Your break is approved — tap Start break on your dashboard.":"Your break request was rejected. Speak to your manager.","dashboard","break");
  AuthService::audit("break_".$decision,"break_requests",(int)$id,"Break request ".$decision); flash("success","Break request ".$decision."."); redirect("break-requests/".$id); }
 public function setBreakCode($id){ $u=AuthMiddleware::requireLogin(); csrf_check();
  if(!AuthService::can("branches.edit")&&!AuthService::can("attendance.approve")) abort(403,"No permission to set the manager break code.");
  $branch=Model::find("branches",(int)$id); if(!$branch||!AuthService::canAccessRecord($branch,"branches")) abort(403,"Access denied");
  if(!empty($_POST["disable_code"])){ Model::update("branches",(int)$id,["break_code_hash"=>null]); AuthService::audit("break_code_disabled","branches",(int)$id,"Manager break code disabled"); flash("success","Manager break code disabled for this branch."); redirect("branches/".$id); }
  $code=trim($_POST["break_code"]??"");
  if(!preg_match("/^\d{4,8}$/",$code)){ flash("error","Break code must be 4–8 digits."); redirect("branches/".$id); }
  Model::update("branches",(int)$id,["break_code_hash"=>password_hash($code,PASSWORD_DEFAULT)]);
  AuthService::audit("break_code_set","branches",(int)$id,"Manager break code changed"); flash("success","Manager break code saved. Share it only with managers — staff enter it to start an approved break."); redirect("branches/".$id); }
 public function approveAttendance($id){ AuthMiddleware::requirePermission("attendance.approve"); csrf_check(); $r=Model::find("attendance_records",(int)$id); if(!$r||!AuthService::canAccessRecord($r,"attendance_records")) abort(403,"Access denied");
  Model::update("attendance_records",(int)$id,["status"=>"approved"]); Model::insert("attendance_approvals",["organisation_id"=>$r["organisation_id"],"attendance_id"=>$id,"employee_id"=>$r["employee_id"],"company_id"=>$r["company_id"],"approved_by"=>AuthService::user()["id"],"status"=>"approved","approved_at"=>now_sql()]);
  AuthService::audit("approve","attendance_records",(int)$id,"Attendance approved"); flash("success","Attendance approved."); redirect("attendance/".$id); }
 public function approveAdjustment($id){ AuthMiddleware::requirePermission("attendance.approve"); csrf_check(); $r=Model::find("attendance_adjustments",(int)$id); if(!$r||!AuthService::canAccessRecord($r,"attendance_adjustments")) abort(403,"Access denied");
  $decision=$_POST["decision"]??"approved"; Model::update("attendance_adjustments",(int)$id,["status"=>$decision,"reviewed_by"=>AuthService::user()["id"],"reviewed_at"=>now_sql()]);
  if($decision==="approved"&&!empty($r["attendance_id"])){ $att=Model::find("attendance_records",(int)$r["attendance_id"]); if($att){ $data=["clock_in_at"=>$r["proposed_clock_in_at"]?:$att["clock_in_at"],"clock_out_at"=>$r["proposed_clock_out_at"]?:$att["clock_out_at"]]; if($data["clock_in_at"]&&$data["clock_out_at"]){ $w=max(0,(int)((strtotime($data["clock_out_at"])-strtotime($data["clock_in_at"]))/60)-(int)$att["break_minutes"]); $data["worked_minutes"]=$w; $data["overtime_minutes"]=max(0,$w-((int)$att["scheduled_minutes"]?:480)); } Model::update("attendance_records",$att["id"],$data); } }
  flash("success","Correction ".$decision."."); redirect("attendance-adjustments/".$id); }
 public function approveSwap($id){ AuthMiddleware::requirePermission("shifts.approve"); csrf_check(); $r=Model::find("shift_swap_requests",(int)$id); if(!$r||!AuthService::canAccessRecord($r,"shift_swap_requests")) abort(403,"Access denied");
  $decision=$_POST["decision"]??"approved"; Model::update("shift_swap_requests",(int)$id,["status"=>$decision,"reviewed_by"=>AuthService::user()["id"],"reviewed_at"=>now_sql()]);
  if($decision==="approved"&&!empty($r["requested_with_employee_id"])) Model::update("shift_assignments",(int)$r["shift_assignment_id"],["employee_id"=>$r["requested_with_employee_id"],"status"=>"assigned"]);
  flash("success","Swap ".$decision."."); redirect("shift-swaps/".$id); }
 public function approveLeave($id){ $u=AuthMiddleware::requirePermission("leave.approve"); csrf_check(); $r=Model::find("leave_requests",(int)$id); if(!$r||!AuthService::canAccessRecord($r,"leave_requests")) abort(403,"Access denied");
  if(!empty($u["employee_id"])&&(int)$u["employee_id"]===(int)$r["employee_id"]) abort(403,"You cannot approve your own leave request.");
  $decision=$_POST["decision"]??"approved"; if(!in_array($decision,["approved","rejected"],true)) $decision="approved";
  Model::update("leave_requests",(int)$id,["status"=>$decision,"reviewed_by"=>$u["id"],"reviewed_at"=>now_sql(),"review_notes"=>$_POST["review_notes"]??null]);
  Model::insert("leave_approvals",["organisation_id"=>$r["organisation_id"],"leave_request_id"=>$id,"employee_id"=>$r["employee_id"],"company_id"=>$r["company_id"],"approved_by"=>$u["id"],"status"=>$decision,"approved_at"=>now_sql()]);
  if($decision==="approved"){ $bal=Model::one("SELECT * FROM leave_balances WHERE employee_id=? AND leave_type_id=? AND year=? AND deleted_at IS NULL",[$r["employee_id"],$r["leave_type_id"],date("Y",strtotime($r["start_date"]))]);
   if($bal){ $used=(float)$bal["used_days"]+(float)$r["days"]; Model::update("leave_balances",$bal["id"],["used_days"=>$used,"remaining_days"=>(float)$bal["entitled_days"]-$used]); } }
  $emp=Model::find("employees",(int)$r["employee_id"]); if($emp&&!empty($emp["user_id"])) AuthService::notify($emp["user_id"],$r["organisation_id"],"Leave ".$decision,"Your leave ".$r["start_date"]." to ".$r["end_date"]." was ".$decision.".","leave-requests/".$id,"leave");
  AuthService::audit("leave_".$decision,"leave_requests",(int)$id,"Leave ".$decision); flash("success","Leave ".$decision."."); redirect("leave-requests/".$id); }
 public function approveExpense($id){ $u=AuthMiddleware::requirePermission("expenses.approve"); csrf_check(); $r=Model::find("expenses",(int)$id); if(!$r||!AuthService::canAccessRecord($r,"expenses")) abort(403,"Access denied");
  if(!empty($u["employee_id"])&&(int)$u["employee_id"]===(int)$r["employee_id"]&&($_POST["decision"]??"")==="approved") abort(403,"You cannot approve your own expense.");
  $decision=$_POST["decision"]??"approved"; $data=["status"=>$decision,"reviewed_by"=>$u["id"],"reviewed_at"=>now_sql()]; if($decision==="reimbursed") $data["reimbursed_at"]=now_sql();
  Model::update("expenses",(int)$id,$data); Model::insert("expense_approvals",["organisation_id"=>$r["organisation_id"],"expense_id"=>$id,"employee_id"=>$r["employee_id"],"company_id"=>$r["company_id"],"approved_by"=>$u["id"],"status"=>$decision,"approved_at"=>now_sql()]);
  flash("success","Expense ".$decision."."); redirect("expenses/".$id); }
 public function convertCandidate($id){ AuthMiddleware::requirePermission("recruitment.create"); csrf_check(); $app=Model::find("job_applications",(int)$id); if(!$app||!AuthService::canAccessRecord($app,"job_applications")) abort(403,"Access denied");
  $cand=Model::find("candidates",(int)$app["candidate_id"]); $vac=Model::find("job_vacancies",(int)$app["vacancy_id"]);
  $empId=Model::insert("employees",["organisation_id"=>$app["organisation_id"],"company_id"=>$app["company_id"],"branch_id"=>$vac["branch_id"]??null,"department_id"=>$vac["department_id"]??null,"position_id"=>$vac["position_id"]??null,"employee_code"=>"EMP-".strtoupper(substr(bin2hex(random_bytes(3)),0,6)),"first_name"=>$cand["first_name"],"last_name"=>$cand["last_name"],"email"=>$cand["email"],"phone"=>$cand["phone"],"address"=>$cand["address"],"employment_status"=>"probation","joining_date"=>date("Y-m-d"),"status"=>"active"]);
  Model::update("job_applications",(int)$id,["stage"=>"active_employee","status"=>"hired"]); Model::update("candidates",(int)$cand["id"],["status"=>"hired"]);
  foreach(["Sign contract","Verify right-to-work / identity documents","Set up payroll & salary structure","IT / equipment issued","Induction & training"] as $t) Model::insert("onboarding_tasks",["organisation_id"=>$app["organisation_id"],"employee_id"=>$empId,"candidate_id"=>$cand["id"],"company_id"=>$app["company_id"],"title"=>$t,"due_date"=>date("Y-m-d",time()+604800),"status"=>"pending"]);
  AuthService::audit("convert_candidate","employees",$empId,"Candidate converted to employee"); flash("success","Candidate converted to employee with onboarding checklist."); redirect("employees/".$empId); }
 public function downloadDocument($id){ AuthMiddleware::requirePermission("documents.view"); $r=Model::find("employee_documents",(int)$id); if(!$r||!AuthService::canAccessRecord($r,"employee_documents")) abort(403,"Access denied");
  $path=base_path("storage/".basename(dirname($r["stored_path"]??"documents"))."/".basename($r["stored_path"]??"")); if(empty($r["stored_path"])||!is_file($path)) abort(404,"File not found");
  AuthService::audit("download","employee_documents",(int)$id,"Document downloaded");
  header("Content-Type: ".($r["mime_type"]?:"application/octet-stream")); header("Content-Disposition: attachment; filename=\"".str_replace("\"","", $r["original_name"]?:"document")."\""); header("Content-Length: ".filesize($path)); readfile($path); exit; }
 public function verifyDocument($id){ AuthMiddleware::requirePermission("documents.verify"); csrf_check(); $r=Model::find("employee_documents",(int)$id); if(!$r||!AuthService::canAccessRecord($r,"employee_documents")) abort(403,"Access denied");
  Model::update("employee_documents",(int)$id,["verification_status"=>$_POST["decision"]??"verified"]); flash("success","Document updated."); redirect("documents/".$id); }
 public function returnAsset($id){ AuthMiddleware::requirePermission("assets.edit"); csrf_check(); $r=Model::find("asset_assignments",(int)$id); if(!$r||!AuthService::canAccessRecord($r,"asset_assignments")) abort(403,"Access denied");
  Model::update("asset_assignments",(int)$id,["status"=>"returned","return_date"=>date("Y-m-d"),"condition_on_return"=>$_POST["condition_on_return"]??null]); Model::update("assets",(int)$r["asset_id"],["status"=>"available"]); flash("success","Asset returned."); redirect("asset-assignments/".$id); }
 public function assignUserAccess($id){ AuthMiddleware::requirePermission("users.assign"); csrf_check(); $target=Model::find("users",(int)$id); if(!$target||!AuthService::canAccessRecord($target,"users")) abort(403,"Access denied");
  $pdo=\App\Models\Database::pdo(); $pdo->beginTransaction(); try{
   $pdo->prepare("DELETE FROM user_roles WHERE user_id=?")->execute([$id]);
   foreach((array)($_POST["role_ids"]??[]) as $rid) Model::insert("user_roles",["organisation_id"=>$target["organisation_id"],"user_id"=>$id,"role_id"=>(int)$rid]);
   $pdo->prepare("DELETE FROM user_company_access WHERE user_id=?")->execute([$id]);
   foreach((array)($_POST["company_ids"]??[]) as $cid){ $c=Model::find("companies",(int)$cid); if($c&&AuthService::canAccessRecord($c,"companies")) Model::insert("user_company_access",["organisation_id"=>$target["organisation_id"],"user_id"=>$id,"company_id"=>(int)$cid]); }
   $pdo->prepare("DELETE FROM user_branch_access WHERE user_id=?")->execute([$id]);
   foreach((array)($_POST["branch_ids"]??[]) as $bid){ $b=Model::find("branches",(int)$bid); if($b&&AuthService::canAccessRecord($b,"branches")) Model::insert("user_branch_access",["organisation_id"=>$target["organisation_id"],"user_id"=>$id,"branch_id"=>(int)$bid]); }
   $pdo->commit(); }catch(\Throwable $e){ $pdo->rollBack(); throw $e; }
  AuthService::audit("assign_access","users",(int)$id,"Roles/company/branch access updated"); flash("success","Access updated."); redirect("users/".$id); }
 public function assignRolePermissions($id){ AuthMiddleware::requirePermission("roles.assign"); csrf_check(); $role=Model::find("roles",(int)$id); if(!$role) abort(404,"Role not found");
  $pdo=\App\Models\Database::pdo(); $pdo->prepare("DELETE FROM role_permissions WHERE role_id=?")->execute([$id]);
  foreach((array)($_POST["permission_ids"]??[]) as $pid) Model::insert("role_permissions",["organisation_id"=>$role["organisation_id"],"role_id"=>$id,"permission_id"=>(int)$pid]);
  flash("success","Role permissions updated."); redirect("roles/".$id); }
}

<?php
namespace App\Controllers;
use App\Models\Model; use App\Services\AuthService; use App\Middleware\AuthMiddleware;
class DashboardController extends BaseController{
 public function index(){ $u=AuthMiddleware::requireLogin();
  $count=function($table,$extra="",$params=[]){ [$scope,$sp]=AuthService::scopeSql($table); try{ return (int)Model::scalar("SELECT COUNT(*) FROM `$table` WHERE deleted_at IS NULL AND ($scope) $extra",array_merge($sp,$params)); }catch(\Throwable $e){ return 0; } };
  $today=date("Y-m-d");
  $stats=[
   ["Employees",$count("employees","AND employment_status='active'"),"employees"],
   ["Companies",$count("companies"),"companies"],
   ["Branches",$count("branches"),"branches"],
   ["Present today",$count("attendance_records","AND work_date=?",[$today]),"attendance"],
   ["On leave today",$count("leave_requests","AND status='approved' AND start_date<=? AND end_date>=?",[$today,$today]),"leave-requests"],
   ["Pending leave",$count("leave_requests","AND status='pending'"),"leave-requests"],
   ["Shifts today",$count("shifts","AND shift_date=?",[$today]),"shifts"],
   ["Open tasks",$count("tasks","AND status IN ('pending','in_progress')"),"tasks"],
   ["Documents expiring (30d)",$count("employee_documents","AND expiry_date IS NOT NULL AND expiry_date<=?",[date("Y-m-d",time()+2592000)]),"documents"],
   ["Pending expenses",$count("expenses","AND status='pending'"),"expenses"],
  ];
  [$scope,$sp]=AuthService::scopeSql("announcements"); $ann=[]; try{ $ann=Model::query("SELECT * FROM announcements WHERE deleted_at IS NULL AND status='published' AND ($scope) ORDER BY created_at DESC LIMIT 5",$sp); }catch(\Throwable $e){}
  [$scope2,$sp2]=AuthService::scopeSql("shifts"); $upcoming=[]; try{ $upcoming=Model::query("SELECT * FROM shifts WHERE deleted_at IS NULL AND shift_date>=? AND ($scope2) ORDER BY shift_date,start_time LIMIT 8",array_merge([$today],$sp2)); }catch(\Throwable $e){}
  // attendance last 7 days for chart
  $chart=[]; for($i=6;$i>=0;$i--){ $d=date("Y-m-d",time()-$i*86400); $chart[]=["label"=>date("D",strtotime($d)),"value"=>$count("attendance_records","AND work_date=?",[$d])]; }
  $myEmployee=null; if(!empty($u["employee_id"])) $myEmployee=Model::find("employees",(int)$u["employee_id"]);
  // --- My attendance state (clock card) ---
  $att=null;
  if($myEmployee){
   $rec=Model::one("SELECT * FROM attendance_records WHERE employee_id=? AND work_date=? AND deleted_at IS NULL ORDER BY id DESC",[$myEmployee["id"],$today]);
   $openBreak=$rec?Model::one("SELECT * FROM attendance_breaks WHERE attendance_id=? AND break_end_at IS NULL AND deleted_at IS NULL ORDER BY id DESC",[$rec["id"]]):null;
   $breakReq=$rec?Model::one("SELECT * FROM break_requests WHERE employee_id=? AND attendance_id=? AND status IN ('pending','approved') AND deleted_at IS NULL ORDER BY id DESC",[$myEmployee["id"],$rec["id"]]):null;
   $branch=!empty($myEmployee["branch_id"])?Model::find("branches",(int)$myEmployee["branch_id"]):null;
   $shift=Model::one("SELECT s.* FROM shifts s JOIN shift_assignments sa ON sa.shift_id=s.id WHERE sa.employee_id=? AND s.shift_date=? AND sa.deleted_at IS NULL ORDER BY s.start_time LIMIT 1",[$myEmployee["id"],$today]);
   $breaksToday=$rec?Model::query("SELECT * FROM attendance_breaks WHERE attendance_id=? AND deleted_at IS NULL ORDER BY id",[$rec["id"]]):[];
   $breakMins=0; foreach($breaksToday as $b){ $breakMins+=$b["break_end_at"]?(int)$b["minutes"]:max(0,(int)round((time()-strtotime($b["break_start_at"]))/60)); }
   $workedMins=0; if($rec&&$rec["clock_in_at"]){ $end=$rec["clock_out_at"]?strtotime($rec["clock_out_at"]):time(); $workedMins=max(0,(int)round(($end-strtotime($rec["clock_in_at"]))/60)-$breakMins); }
   $state="not_in"; if($rec&&$rec["clock_out_at"]) $state="out"; elseif($openBreak) $state="break"; elseif($rec) $state="working";
   $att=["rec"=>$rec,"openBreak"=>$openBreak,"breakReq"=>$breakReq,"branch"=>$branch,"shift"=>$shift,"state"=>$state,"breakMins"=>$breakMins,"workedMins"=>$workedMins,"hasBreakCode"=>$branch&&!empty($branch["break_code_hash"])];
  }
  // --- Manager live board ---
  $live=null;
  if(AuthService::can("attendance.approve")){
   [$scopeA,$spA]=AuthService::scopeSql("attendance_records");
   $todayRows=[]; try{ $todayRows=Model::query("SELECT a.*,e.first_name,e.last_name,b.name branch_name FROM attendance_records a LEFT JOIN employees e ON e.id=a.employee_id LEFT JOIN branches b ON b.id=a.branch_id WHERE a.deleted_at IS NULL AND a.work_date=? AND (".str_replace(["organisation_id","company_id","branch_id"],["a.organisation_id","a.company_id","a.branch_id"],$scopeA).") ORDER BY a.clock_in_at",array_merge([$today],$spA)); }catch(\Throwable $e){}
   foreach($todayRows as &$r){ $r["open_break"]=Model::one("SELECT * FROM attendance_breaks WHERE attendance_id=? AND break_end_at IS NULL AND deleted_at IS NULL",[$r["id"]]); } unset($r);
   [$scopeB,$spB]=AuthService::scopeSql("break_requests");
   $pendingBreaks=[]; try{ $pendingBreaks=Model::query("SELECT br.*,e.first_name,e.last_name FROM break_requests br LEFT JOIN employees e ON e.id=br.employee_id WHERE br.deleted_at IS NULL AND br.status='pending' AND (".str_replace(["organisation_id","company_id","branch_id"],["br.organisation_id","br.company_id","br.branch_id"],$scopeB).") ORDER BY br.requested_at", $spB); }catch(\Throwable $e){}
   $live=["rows"=>$todayRows,"pendingBreaks"=>$pendingBreaks,
     "inNow"=>count(array_filter($todayRows,fn($r)=>!$r["clock_out_at"]&&!$r["open_break"])),
     "onBreak"=>count(array_filter($todayRows,fn($r)=>$r["open_break"])),
     "out"=>count(array_filter($todayRows,fn($r)=>$r["clock_out_at"]))];
  }
  $this->view("dashboard",["stats"=>$stats,"announcements"=>$ann,"upcoming"=>$upcoming,"chart"=>$chart,"myEmployee"=>$myEmployee,"att"=>$att,"live"=>$live,"title"=>"Dashboard"]);
 }
 public function notifications(){ $u=AuthMiddleware::requireLogin(); $rows=Model::query("SELECT * FROM notifications WHERE user_id=? AND deleted_at IS NULL ORDER BY created_at DESC LIMIT 100",[$u["id"]]); $this->view("notifications",["rows"=>$rows]); }
 public function markNotificationsRead(){ $u=AuthMiddleware::requireLogin(); csrf_check(); Model::query("UPDATE notifications SET is_read=1,read_at=? WHERE user_id=?",[now_sql(),$u["id"]]); flash("success","Notifications marked read."); redirect("notifications"); }
}

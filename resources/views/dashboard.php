<?php $title="Dashboard"; ?>
<div class="hero card"><div><h1>Hello, <?=e(explode(" ",$user["name"])[0])?> </h1><p class="muted">Today is <?=e(date("l j F Y"))?>. Here is your workforce at a glance.</p></div></div>

<?php if($myEmployee&&$att): $rec=$att["rec"]; $branch=$att["branch"]; $geo=$branch&&!empty($branch["geofence_enabled"])&&$branch["latitude"]!==null; ?>
<section class="card attendance-card" id="attendanceCard" aria-label="My attendance">
 <div class="att-head">
  <div><h2>My attendance today</h2>
  <p class="att-status">
   <?php if($att["state"]==="not_in"):?><span class="badge badge-pending">Not clocked in</span>
   <?php elseif($att["state"]==="working"):?><span class="badge badge-approved">● Working since <?=e(date("H:i",strtotime($rec["clock_in_at"])))?></span>
   <?php elseif($att["state"]==="break"):?><span class="badge badge-pending">On break since <?=e(date("H:i",strtotime($att["openBreak"]["break_start_at"])))?></span>
   <?php else:?><span class="badge">Clocked out <?=e(date("H:i",strtotime($rec["clock_out_at"])))?></span><?php endif;?>
   <?php if($att["shift"]):?><span class="muted">Shift: <?=e($att["shift"]["title"])?> <?=e(substr($att["shift"]["start_time"],0,5))?>–<?=e(substr($att["shift"]["end_time"],0,5))?></span><?php endif;?>
  </p></div>
  <div class="att-timer" <?php if($att["state"]==="working"||$att["state"]==="break"):?>data-timer-since="<?=e($att["state"]==="break"?$att["openBreak"]["break_start_at"]:$rec["clock_in_at"])?>"<?php endif;?>>
   <strong id="attElapsed"><?=e(minutes_label($att["state"]==="break"?max(0,(int)round((time()-strtotime($att["openBreak"]["break_start_at"]))/60)):$att["workedMins"]))?></strong>
   <small><?=$att["state"]==="break"?"on break":"worked so far"?></small>
  </div>
 </div>
 <div class="att-meta">
  <span>Clock in: <strong><?=$rec&&$rec["clock_in_at"]?e(date("H:i",strtotime($rec["clock_in_at"]))):"—"?></strong><?php if($rec&&$rec["clock_in_distance_m"]!==null):?> <small class="muted">(<?=e($rec["clock_in_distance_m"])?> m from branch )</small><?php endif;?></span>
  <span>Breaks: <strong><?=e(minutes_label($att["breakMins"]))?></strong></span>
  <span>Clock out: <strong><?=$rec&&$rec["clock_out_at"]?e(date("H:i",strtotime($rec["clock_out_at"]))):"—"?></strong><?php if($rec&&$rec["clock_out_distance_m"]!==null):?> <small class="muted">(<?=e($rec["clock_out_distance_m"])?> m )</small><?php endif;?></span>
  <?php if($branch):?><span>Branch: <strong><?=e($branch["name"])?></strong><?php if($branch["address"]):?> <small class="muted"><?=e($branch["address"])?></small><?php endif;?></span><?php endif;?>
 </div>

 <?php if($geo):?>
 <div class="location-panel" id="locationPanel" data-branch-lat="<?=e($branch["latitude"])?>" data-branch-lng="<?=e($branch["longitude"])?>" data-radius="<?=e(max(25,min(1000,(int)($branch["geofence_radius_m"]?:120))))?>">
  <span><strong>Location check</strong> — you must be within <?=e(max(25,min(1000,(int)($branch["geofence_radius_m"]?:120))))?> m of <?=e($branch["address"]?:$branch["name"])?> to clock in/out.</span>
  <button type="button" class="btn btn-sm" id="checkLocationBtn">Check my location</button>
  <span id="locationResult" class="muted" role="status">Not checked yet.</span>
 </div>
 <?php endif;?>

 <form method="post" action="<?=e(app_url("attendance/clock"))?>" class="att-form" id="clockForm"><?=csrf_field()?>
  <input type="hidden" name="employee_id" value="<?=e($myEmployee["id"])?>">
  <input type="hidden" name="gps_latitude" id="gpsLat"><input type="hidden" name="gps_longitude" id="gpsLng"><input type="hidden" name="gps_accuracy" id="gpsAcc">
  <?php if($att["state"]==="not_in"):?>
   <button class="btn btn-primary btn-big" name="action" value="clock_in" data-needs-gps="<?= $geo?1:0 ?>">Clock In</button>
  <?php elseif($att["state"]==="out"):?>
   <p class="muted">You have finished for today. Worked <?=e(minutes_label($att["workedMins"]))?> including <?=e(minutes_label($att["breakMins"]))?> break.</p>
  <?php elseif($att["state"]==="break"):?>
   <button class="btn btn-primary btn-big" name="action" value="break_end">End Break — back to work</button>
  <?php else: /* working */ ?>
   <?php if($att["breakReq"]&&$att["breakReq"]["status"]==="approved"):?>
    <div class="alert alert-success">Break approved by your manager. <button class="btn btn-primary" name="action" value="break_start">Start break now</button></div>
   <?php elseif($att["breakReq"]&&$att["breakReq"]["status"]==="pending"):?>
    <div class="alert">Break request sent — waiting for manager approval. Your break will start only after approval (or enter the manager code below).</div>
   <?php else:?>
    <div class="break-request">
     <label>Break length
      <select name="requested_minutes"><option value="15">15 minutes</option><option value="30" selected>30 minutes</option><option value="45">45 minutes</option><option value="60">60 minutes</option></select></label>
     <label>Reason (optional)<input name="reason" placeholder="e.g. lunch"></label>
     <button class="btn" name="action" value="break_request">Request Break</button>
    </div>
   <?php endif;?>
   <?php if($att["hasBreakCode"]):?>
    <div class="break-code">
     <label>Manager code <small class="muted">(ask your manager — break starts if code matches)</small>
      <input name="manager_code" inputmode="numeric" autocomplete="off" maxlength="8" placeholder="Enter manager code"></label>
     <button class="btn" name="action" value="break_code">Start break with code</button>
    </div>
   <?php else:?>
    <p class="muted small">No manager break code set for your branch — breaks start after manager approval.</p>
   <?php endif;?>
   <button class="btn btn-danger btn-big" name="action" value="clock_out" data-needs-gps="<?= $geo?1:0 ?>">Clock Out</button>
  <?php endif;?>
 </form>
</section>
<?php endif;?>

<?php if($live):?>
<section class="card live-board" aria-label="Live attendance board">
 <div class="row-between"><h2>Live board — today</h2><span class="muted"><strong><?=e($live["inNow"])?></strong> working · <strong><?=e($live["onBreak"])?></strong> on break · <strong><?=e($live["out"])?></strong> clocked out · <strong><?=e(count($live["pendingBreaks"]))?></strong> break request(s) waiting</span></div>
 <?php if($live["pendingBreaks"]):?><div class="pending-breaks"><h3>Break requests waiting for you</h3>
  <?php foreach($live["pendingBreaks"] as $br):?><div class="pending-row"><span><strong><?=e(trim($br["first_name"]." ".$br["last_name"]))?></strong> wants <?=e($br["requested_minutes"])?> min<?= $br["reason"]?" — ".e($br["reason"]):"" ?> <small class="muted">(<?=e(date("H:i",strtotime($br["requested_at"])))?>)</small></span>
   <form method="post" action="<?=e(app_url("break-requests/".$br["id"]."/approve"))?>" class="inline-form"><?=csrf_field()?><button class="btn btn-primary btn-sm" name="decision" value="approved">Approve break</button><button class="btn btn-danger btn-sm" name="decision" value="rejected">Reject</button></form></div><?php endforeach;?></div><?php endif;?>
 <?php if(!$live["rows"]):?><p class="muted">Nobody has clocked in yet today.</p><?php else:?>
 <div class="table-wrap"><table><thead><tr><th>Employee</th><th>Branch</th><th>Clock in</th><th>Distance</th><th>Status</th><th>Clock out</th></tr></thead><tbody>
 <?php foreach($live["rows"] as $r):?><tr><td><strong><?=e(trim($r["first_name"]." ".$r["last_name"]))?></strong></td><td><?=e($r["branch_name"])?></td>
 <td><?=e($r["clock_in_at"]?date("H:i",strtotime($r["clock_in_at"])):"—")?></td>
 <td><?php if($r["clock_in_distance_m"]!==null):?><span class="badge badge-approved"><?=e($r["clock_in_distance_m"])?> m inside</span><?php else:?><span class="muted">—</span><?php endif;?></td>
 <td><?php if($r["clock_out_at"]):?><span class="badge">Clocked out</span><?php elseif($r["open_break"]):?><span class="badge badge-pending">On break since <?=e(date("H:i",strtotime($r["open_break"]["break_start_at"])))?></span><?php else:?><span class="badge badge-approved">● Working</span><?php endif;?></td>
 <td><?=e($r["clock_out_at"]?date("H:i",strtotime($r["clock_out_at"])):"—")?></td></tr><?php endforeach;?>
 </tbody></table></div><?php endif;?>
</section>
<?php endif;?>

<div class="stats"><?php foreach($stats as [$label,$val,$slug]):?><a class="stat card" href="<?=e(app_url($slug))?>"><strong><?=e($val)?></strong><small><?=e($label)?></small></a><?php endforeach;?></div>
<div class="grid2">
<section class="card"><h2>Attendance — last 7 days</h2><?php $max=max(1,max(array_column($chart,"value")));?><div class="bars"><?php foreach($chart as $c):?><div class="bar-wrap"><div class="bar" style="height:<?=max(4,(int)($c["value"]/$max*120))?>px" title="<?=e($c["value"])?>"></div><small><?=e($c["label"])?><br><?=e($c["value"])?></small></div><?php endforeach;?></div></section>
<section class="card"><h2>Upcoming shifts</h2><?php if(!$upcoming):?><p class="muted">No upcoming shifts.</p><?php endif;?><ul class="list"><?php foreach($upcoming as $s):?><li><strong><?=e($s["title"])?></strong> · <?=e($s["shift_date"])?> <?=e(substr($s["start_time"],0,5))?>–<?=e(substr($s["end_time"],0,5))?> <span class="badge"><?=e(labelize($s["status"]))?></span></li><?php endforeach;?></ul></section>
<section class="card"><h2>Announcements</h2><?php if(!$announcements):?><p class="muted">No announcements yet.</p><?php endif;?><?php foreach($announcements as $a):?><article><strong><?=e($a["title"])?></strong><p><?=e(mb_substr(strip_tags($a["body"]),0,220))?></p></article><?php endforeach;?></section>
<section class="card"><h2>Quick actions</h2><div class="actions">
<?php if(\App\Services\AuthService::can("employees.create")&&!\App\Services\AuthService::isEmployeeOnly()):?><a class="btn btn-primary" href="<?=e(app_url("employees/create"))?>">+ Add Employee</a><?php endif;?>
<?php if(\App\Services\AuthService::can("shifts.create")&&!\App\Services\AuthService::isEmployeeOnly()):?><a class="btn" href="<?=e(app_url("shifts/create"))?>">+ Create Shift</a><?php endif;?>
<?php if(\App\Services\AuthService::can("leave.create")): ?><a class="btn" href="<?=e(app_url("leave-requests/create"))?>">Request Leave</a><?php endif;?>
<?php if(\App\Services\AuthService::can("payroll.create")&&!\App\Services\AuthService::isEmployeeOnly()):?><a class="btn" href="<?=e(app_url("payroll/generate"))?>">Generate Payroll</a><?php endif;?>
<?php if(!\App\Services\AuthService::isEmployeeOnly()):?><a class="btn" href="<?=e(app_url("reports"))?>">View Reports</a><?php endif;?></div></section>
</div>

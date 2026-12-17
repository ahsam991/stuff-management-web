<div class="row-between"><h1>Reports &amp; Analytics</h1><a class="btn" href="?<?=e(http_build_query(array_merge($_GET,["export"=>"csv"])))?>">Export CSV</a></div>
<form method="get" class="card filters"><label>From<input type="date" name="from" value="<?=e($from)?>"></label><label>To<input type="date" name="to" value="<?=e($to)?>"></label>
<label>Company<select name="company_id"><option value="">All</option><?php foreach(\App\Controllers\CrudController::fkOptions("companies") as $id=>$lab):?><option value="<?=e($id)?>" <?=$companyId==$id?"selected":""?>><?=e($lab)?></option><?php endforeach;?></select></label>
<label>Branch<select name="branch_id"><option value="">All</option><?php foreach(\App\Controllers\CrudController::fkOptions("branches") as $id=>$lab):?><option value="<?=e($id)?>" <?=$branchId==$id?"selected":""?>><?=e($lab)?></option><?php endforeach;?></select></label>
<label>Department<select name="department_id"><option value="">All</option><?php foreach(\App\Controllers\CrudController::fkOptions("departments") as $id=>$lab):?><option value="<?=e($id)?>" <?=$deptId==$id?"selected":""?>><?=e($lab)?></option><?php endforeach;?></select></label>
<button class="btn btn-primary">Run report</button></form>
<div class="stats">
<div class="stat card"><strong><?=e($emp["total"]??0)?></strong><small>Employees (<?=e($emp["active"]??0)?> active)</small></div>
<div class="stat card"><strong><?=e(minutes_label($att["worked"]??0))?></strong><small>Worked hours</small></div>
<div class="stat card"><strong><?=e(minutes_label($att["overtime"]??0))?></strong><small>Overtime</small></div>
<div class="stat card"><strong><?=e($att["late"]??0)?> / <?=e($att["absent"]??0)?></strong><small>Late / Absent</small></div>
<div class="stat card"><strong><?=e(money($pay["gross"]??0))?></strong><small>Payroll gross</small></div>
<div class="stat card"><strong><?=e(money($pay["net"]??0))?></strong><small>Payroll net</small></div>
<div class="stat card"><strong><?=e(money($exp["amount"]??0))?></strong><small>Approved expenses</small></div>
<div class="stat card"><strong><?=e($tasks["completed"]??0)?>/<?=e($tasks["total"]??0)?></strong><small>Tasks completed</small></div></div>
<div class="card"><h2>Employees by department</h2><?php $max=max(1,max(array_column($byDept,"value")?:[1])); foreach($byDept as $d):?><div class="hbar"><span><?=e($d["label"])?></span><div class="hbar-track"><div class="hbar-fill" style="width:<?=(int)($d["value"]/$max*100)?>%"></div></div><strong><?=e($d["value"])?></strong></div><?php endforeach;?></div>

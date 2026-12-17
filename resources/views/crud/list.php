<?php $title=$mod["label"]; $fkTables=[]; foreach($mod["fields"] as $f) if($f["type"]==="fk") $fkTables[$f["name"]]=$f["options"]; ?>
<div class="row-between"><h1><?=e($mod["label"])?></h1><div class="actions">
<?php if($slug==="attendance"):?><a class="btn btn-primary" href="<?=e(app_url("dashboard"))?>">Clock in / out &amp; breaks</a><?php endif;?>
<a class="btn" href="?<?=e(http_build_query(array_merge($_GET,["export"=>"csv"])))?>">CSV</a>
<?php if($slug!=="audit-log"&&\App\Services\AuthService::can($mod["permission"].".create")):?><a class="btn btn-primary" href="<?=e(app_url($slug."/create"))?>">+ New <?=e(rtrim($mod["label"],"s"))?></a><?php endif;?></div></div>
<?php if($slug==="documents"&&!empty($expiring)):?><div class="alert alert-error"><strong>Expiring within 30 days:</strong> <?php foreach($expiring as $d):?><a href="<?=e(app_url("documents/".$d["id"]))?>"><?=e($d["title"])?> (<?=e($d["expiry_date"])?>)</a> · <?php endforeach;?></div><?php endif;?>
<?php $filtersActive=!empty(array_filter($_GET,fn($v)=>$v!==""&&$v!==null)); ?>
<details class="card filters-wrap" <?=$filtersActive?"open":""?>><summary>Filters<?= $filtersActive?" (active)":"" ?></summary>
<form method="get" class="filters" role="search">
<label>Search<input name="q" value="<?=e($q)?>" placeholder="Search…"></label>
<?php foreach($mod["fields"] as $f): if($f["type"]==="fk"):?><label><?=e(field_label($f["name"]))?><select name="<?=e($f["name"])?>"><option value="">All</option><?php foreach(\App\Controllers\CrudController::fkOptions($f["options"]) as $id=>$lab):?><option value="<?=e($id)?>" <?=(($_GET[$f["name"]]??"")==$id)?"selected":""?>><?=e($lab)?></option><?php endforeach;?></select></label><?php endif; endforeach;?>
<label>From<input type="date" name="from" value="<?=e($_GET["from"]??"")?>"></label><label>To<input type="date" name="to" value="<?=e($_GET["to"]??"")?>"></label>
<button class="btn btn-primary" type="submit">Filter</button><a class="btn btn-ghost" href="<?=e(app_url($slug))?>">Reset</a></form></details>
<div class="card table-wrap"><table><thead><tr><?php foreach($mod["columns"] as $c):?><th><?=e(field_label($c))?></th><?php endforeach;?><th>Actions</th></tr></thead><tbody>
<?php if(!$rows):?><tr><td colspan="<?=count($mod["columns"])+1?>" class="muted center">No records found.</td></tr><?php endif;?>
<?php foreach($rows as $r):?><tr><?php foreach($mod["columns"] as $c):?><td><?php $v=$r[$c]??""; if(isset($fkTables[$c])) $v=\App\Controllers\CrudController::fkLabel($fkTables[$c],$v); if($c==="status"||str_ends_with($c,"_status")):?><span class="badge badge-<?=e(preg_replace("/[^a-z_]/","",strtolower((string)$v)))?>"><?=e(labelize($v))?></span><?php elseif(str_contains($c,"minutes")): echo e(minutes_label($v)); elseif(preg_match("/pay|amount|rate|gross|net|total_/",$c)&&is_numeric($v)): echo e(money($v)); elseif($c==="clock_in_distance_m"||$c==="clock_out_distance_m"): echo $v===null||$v===""?"—":e($v." m "); else: echo e(mb_substr((string)value_label($c,$v),0,80)); endif;?></td><?php endforeach;?>
<td class="nowrap"><a class="btn btn-sm" href="<?=e(app_url($slug."/".$r["id"]))?>">View</a>
<?php if($slug!=="audit-log"&&\App\Services\AuthService::can($mod["permission"].".edit")):?><a class="btn btn-sm" href="<?=e(app_url($slug."/".$r["id"]."/edit"))?>">Edit</a><?php endif;?>
<?php if($slug==="documents"&&!empty($r["stored_path"])):?><a class="btn btn-sm" href="<?=e(app_url("documents/".$r["id"]."/download"))?>">Download</a><?php endif;?>
<?php if($slug==="break-requests"&&($r["status"]??"")==="pending"&&\App\Services\AuthService::can("attendance.approve")):?><form method="post" action="<?=e(app_url("break-requests/".$r["id"]."/approve"))?>" class="inline-form"><?=csrf_field()?><button class="btn btn-sm btn-primary" name="decision" value="approved">Approve</button><button class="btn btn-sm btn-danger" name="decision" value="rejected">Reject</button></form><?php endif;?>
<?php if($slug==="payslips"):?><a class="btn btn-sm" href="<?=e(app_url("payslips/".$r["id"]."/print"))?>" target="_blank">Print / PDF</a><?php endif;?>
</td></tr><?php endforeach;?></tbody></table>
<div class="row-between"><span class="muted"><?=e($total)?> record(s) · Page <?=e($page)?></span><span>
<?php if($page>1):?><a class="btn btn-sm" href="?<?=e(http_build_query(array_merge($_GET,["page"=>$page-1])))?>">← Prev</a><?php endif;?>
<?php if($page*$per<$total):?><a class="btn btn-sm" href="?<?=e(http_build_query(array_merge($_GET,["page"=>$page+1])))?>">Next →</a><?php endif;?></span></div></div>

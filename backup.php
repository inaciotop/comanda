<?php
require_once __DIR__.'/db.php';
if (empty($_SESSION['comanda_logged_in'])) { header('Location: login.php'); exit; }
$pdo=db();$state=$pdo->query('SELECT payload,updated_at FROM app_state WHERE id=1')->fetch();$orders=$pdo->query('SELECT id,table_name,order_date,total,payload,created_at FROM orders ORDER BY id')->fetchAll();
$data=['format'=>'comanda-brossardo-backup-v1','generated_at'=>date(DATE_ATOM),'state'=>$state?json_decode($state['payload'],true):null,'orders'=>array_map(function($o){$o['payload']=json_decode($o['payload'],true);return $o;},$orders)];
header('Content-Type: application/json; charset=utf-8');header('Content-Disposition: attachment; filename="comanda-brossardo-backup-'.date('Y-m-d_His').'.json"');echo json_encode($data,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);

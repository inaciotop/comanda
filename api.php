<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
header('Content-Type: application/json; charset=utf-8');
if (empty($_SESSION['comanda_logged_in'])) { http_response_code(401); echo json_encode(['ok'=>false,'error'=>'Sessão encerrada. Entre novamente.']); exit; }
function body(): array { $v=json_decode(file_get_contents('php://input'),true); return is_array($v)?$v:[]; }
function reply(array $data,int $code=200): never { http_response_code($code); echo json_encode($data,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES); exit; }
try {
  $pdo=db(); $action=$_GET['action'] ?? '';
  if ($action==='get_state') {
    $row=$pdo->query('SELECT payload FROM app_state WHERE id=1')->fetch();
    reply(['ok'=>true,'state'=>$row?json_decode($row['payload'],true):null]);
  }
  if ($action==='save_state') {
    $b=body(); if (!isset($b['state']) || !is_array($b['state'])) reply(['ok'=>false,'error'=>'Dados inválidos.'],400);
    $json=json_encode($b['state'],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
    if ($json===false || strlen($json)>5_000_000) reply(['ok'=>false,'error'=>'Dados excedem o limite permitido.'],413);
    $s=$pdo->prepare('INSERT INTO app_state (id,payload,updated_at) VALUES (1,?,NOW()) ON DUPLICATE KEY UPDATE payload=VALUES(payload), updated_at=NOW()'); $s->execute([$json]);
    reply(['ok'=>true]);
  }
  if ($action==='save_order') {
    $b=body(); $table=$b['table']??null; $products=$b['products']??[];
    if (!is_array($table)||!is_array($products)) reply(['ok'=>false,'error'=>'Pedido inválido.'],400);
    $total=0; $lines=[]; $qty=$table['qty']??[];
    foreach($products as $p){$id=(string)($p['id']??'');$q=max(0,(int)($qty[$id]??0));$price=max(0,(float)($p['price']??0));if($q>0){$subtotal=$q*$price;$total+=$subtotal;$lines[]=['produto'=>(string)($p['name']??''),'categoria'=>(string)($p['category']??''),'quantidade'=>$q,'preco_unitario'=>$price,'subtotal'=>$subtotal];}}
    $snapshot=['restaurante'=>(string)($b['restaurant']??''),'mesa'=>(string)($table['name']??''),'data'=>(string)($b['date']??date('Y-m-d')),'itens'=>$lines,'acompanhamentos'=>$table['sides']??[],'lista_acompanhamentos'=>$b['sides']??[],'observacoes'=>(string)($table['notes']??''),'total'=>$total];
    $s=$pdo->prepare('INSERT INTO orders (table_name,order_date,total,payload,created_at) VALUES (?,?,?,?,NOW())');$s->execute([$snapshot['mesa'],$snapshot['data'],$total,json_encode($snapshot,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)]);
    reply(['ok'=>true,'order_id'=>(int)$pdo->lastInsertId()]);
  }
  if ($action==='list_orders') { $rows=$pdo->query('SELECT id,table_name,order_date,total,created_at FROM orders ORDER BY id DESC LIMIT 200')->fetchAll(); reply(['ok'=>true,'orders'=>$rows]); }
  reply(['ok'=>false,'error'=>'Ação não reconhecida.'],404);
} catch(Throwable $e) { error_log((string)$e); reply(['ok'=>false,'error'=>'Erro interno no servidor. Verifique a configuração do banco de dados.'],500); }

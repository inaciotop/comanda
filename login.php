<?php
require_once __DIR__ . '/auth.php';
if (!is_file(__DIR__ . '/config.php')) { header('Location: install.php'); exit; }
if (!empty($_SESSION['comanda_logged_in'])) { header('Location: index.php'); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $c=app_config();
    if (password_verify((string)($_POST['password'] ?? ''), $c['admin_hash'])) {
        session_regenerate_id(true); $_SESSION['comanda_logged_in']=true; header('Location: index.php'); exit;
    }
    $error='Senha incorreta.';
}
?><!doctype html><html lang="pt-BR"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Acesso — Comanda Brossardo</title><style>body{font-family:Arial;background:#eee;display:grid;place-items:center;min-height:100vh;margin:0}.box{background:white;padding:28px;border:1px solid #ccc;border-radius:10px;width:min(90%,360px)}input,button{box-sizing:border-box;width:100%;padding:12px;margin-top:10px}button{background:#e9d84e;border:0;font-weight:bold;cursor:pointer}.err{color:#a22}</style><div class="box"><h2>Comanda Digital</h2><p>Informe a senha de acesso.</p><?php if($error):?><p class="err"><?=htmlspecialchars($error)?></p><?php endif?><form method="post"><input type="password" name="password" placeholder="Senha" required autofocus><button>Entrar</button></form></div></html>

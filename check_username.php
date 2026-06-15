<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'conecta_mysql.inc.php';
$username = trim($_POST['username'] ?? '');
if ($username === '') { echo json_encode(['exists'=>false]); exit; }
$stmt = $conexao->prepare("SELECT id FROM cadastro WHERE username = ? LIMIT 1");
$stmt->bind_param('s', $username);
$stmt->execute();
$stmt->store_result();
echo json_encode(['exists' => $stmt->num_rows > 0]);
$stmt->close();
$conexao->close();
?>

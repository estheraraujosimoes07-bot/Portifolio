<?php
// login.php - autentica usuário via POST (username/email + senha)
header('Content-Type: application/json; charset=utf-8');
require_once 'conecta_mysql.inc.php'; // espera $conexao

$login = trim($_POST['login'] ?? '');
$senha = $_POST['senha'] ?? '';

if (empty($login) || empty($senha)) {
    echo json_encode(['success'=>false, 'message'=>'Preencha usuário/e-mail e senha.']);
    exit;
}

// buscar por username ou email
$stmt = $conexao->prepare("SELECT id, username, email, password_hash FROM cadastro WHERE username = ? OR email = ? LIMIT 1");
$stmt->bind_param('ss', $login, $login);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) {
    echo json_encode(['success'=>false, 'message'=>'Usuário não encontrado.']);
    exit;
}
$stmt->bind_result($id, $username_db, $email_db, $password_hash_db);
$stmt->fetch();

if (password_verify($senha, $password_hash_db)) {
    // iniciar sessão opcional — para backend
    session_start();
    $_SESSION['user_id'] = $id;
    $_SESSION['username'] = $username_db;

    echo json_encode(['success'=>true, 'message'=>'Login bem sucedido.','username'=>$username_db]);
} else {
    echo json_encode(['success'=>false, 'message'=>'Senha incorreta.']);
}
$stmt->close();
$conexao->close();
?>

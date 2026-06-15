<?php
// ================================
// CONEXÃO COM O BANCO
// ================================
$conexao = new mysqli("localhost", "root", "", "domarkdb");

if ($conexao->connect_error) {
    echo "erro_conexao";
    exit;
}

// ================================
// RECEBER DADOS
// ================================
$nome = $_POST['nome'] ?? '';
$cpf = $_POST['cpf'] ?? '';
$nascimento = $_POST['nascimento'] ?? '';
$email = $_POST['email'] ?? '';
$cidade = $_POST['cidade'] ?? '';
$estado = $_POST['estado'] ?? '';
$senha = $_POST['senha'] ?? '';

// ================================
// VALIDAR CAMPOS VAZIOS
// ================================
if (!$nome || !$cpf || !$nascimento || !$email || !$cidade || !$estado || !$senha) {
    echo "dados_incompletos";
    exit;
}

// ================================
// VALIDAR IDADE (NO BACKEND TAMBÉM!)
// ================================
$hoje = new DateTime();
$nasc = new DateTime($nascimento);
$idade = $hoje->diff($nasc)->y;

if ($idade < 18) {
    echo "menor de idade";
    exit;
}

// ================================
// VALIDAR SENHA
// ================================
if (strlen($senha) < 4) {
    echo "senha curta";
    exit;
}

// ================================
// HASH DA SENHA
// ================================
$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

// ================================
// VER SE JÁ EXISTE CPF OU EMAIL
// ================================
$check = $conexao->prepare("SELECT id FROM cadastro WHERE cpf = ? OR email = ?");
$check->bind_param("ss", $cpf, $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo "já existe";
    exit;
}
$check->close();

// ================================
// INSERIR NO BANCO
// ================================
$ins = $conexao->prepare("
    INSERT INTO cadastro (nome, cpf, nascimento, email, cidade, estado, senha)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

if (!$ins) {
    echo "erro_prepare";
    exit;
}

$ins->bind_param("sssssss", $nome, $cpf, $nascimento, $email, $cidade, $estado, $senha_hash);

if ($ins->execute()) {
    echo "sucesso";
} else {
    echo "erro_inserir";
}

$ins->close();
$conexao->close();
?>


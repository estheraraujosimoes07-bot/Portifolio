<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'domarkdb';
$db_port = 3306;

$conexao = new mysqli($db_host, $db_user, $db_pass, $db_name, $db_port);
if ($conexao->connect_errno) {
    die("Falha ao conectar ao MySQL: (" . $conexao->connect_errno . ") " . $conexao->connect_error);
}
$conexao->set_charset('utf8mb4');

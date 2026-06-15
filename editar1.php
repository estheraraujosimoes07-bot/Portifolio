<?php
 
echo "Atualizando o cadastro!<br>";
 
 
$Nome   = $_POST['Nome'];
$Email  = $_POST['Email'];
$Cidade = $_POST['Cidade'];
$Estado = $_POST['Estado'];
 
 
$base = mysqli_connect("localhost", "root", "", "domarkdb") or die("Erro de conexão!");
 
 
$regra = "UPDATE cadastro SET Email='$Email', Cidade='$Cidade', Estado='$Estado' WHERE Nome='$Nome'";
 
 
$res = mysqli_query($base, $regra) or die("Deu errado na atualização!");
 
 
echo "<br>Cadastro atualizado com sucesso!<br>";
 
 
include 'lista.inc.php';
?>
<?php
 
$var=$_GET['a'];
$base=mysqli_connect('localhost','root','','domarkdb') or die("erro de conexão");
$apagar="DELETE FROM cadastro WHERE nome='$var'";
mysqli_query($base, $apagar);
 
echo("Registro excluído com sucesso!<br>");
echo("**********************************************************************************");
include 'lista.inc.php';
 
?>

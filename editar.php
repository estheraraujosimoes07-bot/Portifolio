<?php
 
$var = $_GET['a'];
 
$base = mysqli_connect("localhost", "root", "", "domarkdb") or die("Erro de conexão!");
 
$regra = "SELECT * FROM cadastro WHERE nome = '$var'";
 
$res = mysqli_query($base, $regra);
 
$mostrar = mysqli_fetch_array($res);
 
echo "<br>Altere os dados do seu cadastro.<br>";
?>
 
<form method="POST" action="editar1.php">
<pre>
Nome:     <input type="text" size="35" maxlength="256" name="Nome" value="<?php echo $mostrar['Nome']; ?>" readonly="true" />
 
E-mail:   <input type="text" size="35" maxlength="256" name="Email" value="<?php echo $mostrar['Email']; ?>" />
 
Cidade:   <input type="text" size="35" maxlength="256" name="Cidade" value="<?php echo $mostrar['Cidade']; ?>" />
 
Estado:   <input type="text" size="2" maxlength="2" name="Estado" value="<?php echo $mostrar['Estado']; ?>" />

 
<input type="submit" value="Atualizar Cadastro!" name="enviar">
</pre>
</form>
<?php
 
$base = mysqli_connect('localhost', 'root', '', 'domarkdb') or die("erro de conexão");
 
$regra1 = "SELECT * FROM cadastro WHERE estado = 'SP' ORDER BY nome";
$regra2 = "SELECT * FROM cadastro WHERE estado <> 'SP' ORDER BY nome";
 
$res = mysqli_query($base, $regra1);
$res2 = mysqli_query($base, $regra2);
 
echo "
<style>
  table {
    border-collapse: collapse;
    width: 100%;
    margin-bottom: 30px;
  }
  table, th, td {
    border: 1px solid black;
  }
  th, td {
    padding: 8px;
    text-align: left;
  }
  .btn {
    display: inline-block;
    padding: 5px 10px;
    margin-right: 5px;
    background-color: #4CAF50;
    color: white;
    text-decoration: none;
    border-radius: 3px;
    border: 1px solid #3e8e41;
    font-size: 14px;
  }
  .btn.apagar {
    background-color: #f44336;
    border: 1px solid #d32f2f;
  }
</style>
 
<h2>Cadastros de usuários do estado de SP</h2>
<table>
  <tr>
    <th>nome</th>
    <th>email</th>
    <th>cidade</th>
    <th>estado</th>
    <th>ações</th>
  </tr>
";
 
while ($mostrar = mysqli_fetch_array($res)) {
    echo "<tr>
      <td>" . htmlspecialchars($mostrar['Nome']) . "</td>
      <td>" . htmlspecialchars($mostrar['Email']) . "</td>
      <td>" . htmlspecialchars($mostrar['Cidade']) . "</td>
      <td>" . htmlspecialchars($mostrar['Estado']) . "</td>
      <td>
        <a class='btn apagar' href='apaga.php?a=" . urlencode($mostrar['Nome']) . "'>apagar</a>
        <a class='btn' href='editar.php?a=" . urlencode($mostrar['Nome']) . "'>editar</a>
      </td>
    </tr>";
}
 
echo "</table>";
 
echo "
<h2>Cadastros de usuários de outros estados</h2>
<table>
  <tr>
    <th>nome</th>
    <th>email</th>
    <th>cidade</th>
    <th>estado</th>
    <th>ações</th>
  </tr>
";
 
while ($mostrar2 = mysqli_fetch_array($res2)) {
    echo "<tr>
      <td>" . htmlspecialchars($mostrar2['Nome']) . "</td>
      <td>" . htmlspecialchars($mostrar2['Email']) . "</td>
      <td>" . htmlspecialchars($mostrar2['Cidade']) . "</td>
      <td>" . htmlspecialchars($mostrar2['Estado']) . "</td>
      <td>
        <a class='btn apagar' href='apaga.php?a=" . urlencode($mostrar2['Nome']) . "'>apagar</a>
        <a class='btn' href='editar.php?a=" . urlencode($mostrar2['Nome']) . "'>editar</a>

      </td>
    </tr>";
}
 
echo "</table>";
?>
 
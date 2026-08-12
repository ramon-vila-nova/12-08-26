<?php 
echo "sistema";
$hostname = "localhost";
$username = "root";
$password = "";
$dbname ="exemplo";

$conexao = mysqli_connect($hostname, $username,$password,$dbname);

if(!$conexao) {
    die("erro na conexao comobanco de dados");
}

$sql = "SELECT * FROM `usuario`";

$resutlado = mysqli_query($conexao,$sql);

foreach($resutlado as $usuario) {
    echo $usuario['nome'] . "<br>";
}
?>


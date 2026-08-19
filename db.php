<?php
echo "sistema";
$hostname = "localhost";
$username = "root";
$password = "";
$dbname ="exemplo";

$conexao = mysqli_connect($hostname, $username,$password,$dbname);

if(!$conexao) {
    die("erro na conexao comobanco de dados" . mysqli_connect_error());
}

?>
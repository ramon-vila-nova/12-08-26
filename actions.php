<?php
include "db.php";
function selecionatabela ($tabela) {
    global $conexao;

    $sql = "SELECT * FROM $tabela";
    $resultados = mysqli_query($conexao,$sql);

    return $resultados;
}
function criarUsuarios($nome) {
    global $conexao;

    $sql = "INSERT INTO usuarios(nome) VALUES ('$nome')";
    $resultados = mysqli_query($conexao,$sql);

    return $resultados;
}
?>
<?php 
include "actions.php";

$usuarios = selecionatabela("usuarios");
if($_SERVER["REQUEST_METHOD"] == "POST"){
  if(isset($_POST['nome'])); {
    $nome = $_POST("nome");
    if($nome != "") {
        criarUsuarios($nome);
      }
   };
  
   header("location: " . $_SERVER["PHP_SELF"]);
   exit;
 }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Projeto de PHP</title>
</head>
<body>
<h1>
    lista de usuarios
    </h1>
  <br>
  <ul>
    <?php if(mysqli_num_rows($usuarios) > 0): ?>
          <?php foreach($usuarios as $usuarios): ?>
         <li>
          <?php echo $usuarios["nome"]; ?>
         </li>
          <?php endforeach; ?>
    <?php else: ?>
     <li> nenhum usuario encontrado.</li>
    <?php endif; ?>
  </ul>
  <br>
  <form action="">
    <input type="text" placeholder="digite um nome..." name="nome">
    <button> Enviar </button>
  </form>
</body>
</html>
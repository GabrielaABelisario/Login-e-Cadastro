<?php
$servidor = "Localhost:3307";
$email = "root";
$senha = "";
$banco = "inf261";

$conexao = mysqli_connect($servidor, $email, $senha, $banco);

if(!$conexao){
    die("Connection failed: " . mysqli_connect_error());
  }
  echo "Conectado!";
?>
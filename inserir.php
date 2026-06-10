<?php
  include "conecta.php";
  echo "inserindo dados...";

  $sql = "insert into usuario(email, senha)
  values ('FFFernando@gmail.com', '1234')";

    if(mysqli_query($conexao, $sql)){
      echo "Cadastrado com sucesso!";
    } else
    {
      echo "Erro: " . $sql . "<br>" . mysqli_error  ($conexao);
    }
    mysqli_close($conexao);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      body {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        font-family: Arial, sans-serif;
        
        background-image: url('noite.jpg');
        background-size: cover;   
        background-position: center; 
        background-repeat: no-repeat; 
        background-attachment: fixed; 
      }

      .principal {
        width: 40%;
        min-width: 320px;
        background-color: rgba(54, 40, 94, 0.94);
        border-radius: 30px;
        padding: 40px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 20px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
      }

      form {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
        gap: 15px;
      }

      .campo-grupo, p {
        width: 80%;
        text-align: center;
      }

      label {
        font-size: 24px;
        color: white;
        display: block;
        margin-bottom: 5px;
      }

      input[type="email"], input[type="password"] {
        width: 100%;
        height: 40px;
        border-radius: 30px;
        border: 0;
        text-align: center;
        font-size: 16px;
        background-color: white;
        color: #333;
      }

      input[type="submit"] {
        width: 100%;
        height: 40px;
        border-radius: 30px;
        border: 0;
        text-align: center;
        font-size: 16px;
        background-color: white;
        color: rgba(54, 40, 94, 0.94);
        font-weight: bold;
        cursor: pointer;
        transition: 0.2s;
        margin-top: 10px;
      }

      input[type="submit"]:hover {
        background-color: #e0e0e0;
      }

      #botaovoltar{
        width: 30%;
      }
    </style>
</head>
<body>

    <div class="principal">
        <h1 style="color:white;">CADASTRO</h1>
        <p style="color: white;">
          <?php 
          date_default_timezone_set('America/Sao_Paulo');
          echo date("d/m/Y");
          echo "<br>";
          ?>
          <span id="relogio"><?php echo date("H:i:s"); ?></span>
        </p>

        <form action="" method="POST">
            <div class="campo-grupo">
                <label for="txt1">Email</label>
                <input type="email" name="email" id="txt1" required>
            </div>
            
            <div class="campo-grupo">
                <label for="txt2">Senha</label>
                <input type="password" name="senha" id="txt2" required>
            </div>

            <input type="submit" value="Cadastrar" name="cadastrar">
            <input type="submit" value="Voltar" name="voltar" id="botaovoltar" formnovalidate>
        </form>

        <p style="color: white;">
        <?php    

          include "conecta.php";

            if (isset($_POST['cadastrar'])) {
                echo "O botão foi clicado!<br>";
                $senha = $_POST['senha'];
                $email = $_POST['email'];            
                $sql = "insert into usuario(email, senha)
                  values ('$email', '$senha')";                
            if(mysqli_query($conexao, $sql))
                {
                  echo "Cadastrado com sucesso!";
                  header("location: login.php");
                } else
                {
                  echo "Erro: " . $sql . "<br>" . mysqli_error  ($conexao);
                }
                mysqli_close($conexao);
            }

            if (isset($_POST['voltar'])) {
              header("location: login.php");
            }
        ?>
        </p>
    </div>

    <script>
        setInterval(() => {
            document.getElementById('relogio').textContent = new Date().toLocaleTimeString('pt-BR');
        }, 1000);
    </script>

</body>
</html>
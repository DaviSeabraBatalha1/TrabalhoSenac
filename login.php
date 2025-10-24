<?php
include('conexao.php');

if(isset($_POST['email']) || isset($_POST['senha'])) {

    if(strlen($_POST['email']) == 0) {
        echo "Preencha seu e-mail";
    } else if(strlen($_POST['senha']) == 0) {
        echo "Preencha sua senha";
    } else {

        $email = $conn->real_escape_string($_POST['email']);
        $senha = $conn->real_escape_string($_POST['senha']);

        $sql_code = "SELECT * FROM cadastro WHERE email = '$email' AND senha = '$senha'";
        $sql_query = $conn->query($sql_code) or die("Falha na execução do código SQL: " . $conn->error);

        $quantidade = $sql_query->num_rows;

        if($quantidade == 1) {
            
            $usuario = $sql_query->fetch_assoc();

            if(!isset($_SESSION)) {
                session_start();
            }

            $_SESSION['id'] = $usuario['id'];
            $_SESSION['nome'] = $usuario['nome'];

            header("Location: painel.php");

        } else {
            echo"
            <META HTTP-EQUIV=REFRESH CONTENT ='0;URL=http://localhost/login_proj/formulario.php'>
            <script type=\"text/javascript\">
                alert(\"Usuário não cadastrado! .\");
            </script>
        ";
             
        }

    }

}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="login.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>


<div class="wrapper">
<h1>Login</h1>
   <form action="" method="POST">
    
   

     <div class="input-box">   
    <input type="text" name="email" placeholder="email" required>
   
    <i class='bx bxs-user'></i>
    </div>

            <div class="input-box">
            <input type="password" name="senha" placeholder="senha" required>
            
            <i class='bx bxs-lock-alt' ></i>
            </div>

            <div class="remeber-forgot">
           
            </div>
            
           <button type="submit" class="btn">Login</button>
       
           <div class="register-link">

<p>Não tenho uma conta <a href="formulario.php">Register</a></p>

           </div>

    </form>

</div>

</body>

</html>
<?php
    include_once('conexao.php');

    if(!empty($_GET['id']))
    {
        $id = $_GET['id'];
        $sqlSelect = "SELECT * FROM cadastro WHERE id=$id";
        $result = $conn->query($sqlSelect);
        if($result->num_rows > 0)
        {
            while($user_data = mysqli_fetch_assoc($result))
            {
                $nome = $user_data['nome'];
                $senha = $user_data['senha'];
                $email = $user_data['email'];
            }
        }
        else
        {
            header('Location: painel.php');
        }
    }
    else
    {
        header('Location: painel.php');
    }
?>







<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuários</title>
    <link rel="stylesheet" href="cadastro.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- Função em javascript para validar o formulário de cadastro -->
    <script type="text/javascript">
    function validar_form(){
        // Obtém os valores dos campos de nome email
        var nome = form_cadastro.nome.value;
        var email = form_cadastro.email.value;
        var senha = form_cadastro.senha.value;

        // Verifica se o campo nome está vazio
        if(nome == ""){
            alert("Campo nome obrigatório");
            form_cadastro.nome.focus();
            return false;
        }

        // Verifica se o campo email está vazio
        if(email == ""){
            alert("Campo email obrigatório");
            form_cadastro.email.focus();
            return false;
        }

         // Verifica se o campo nome está vazio
         if(senha == ""){
            alert("Campo senha obrigatório");
            form_cadastro.senha.focus();
            return false;
        }

        if(
        form_cadastro.email.value.indexOf("@") == -1 ||
        form_cadastro.email.value.indexOf(".") == -1 ||
        form_cadastro.email.value == "" ||
        form_cadastro.email.value == null) {
            alert("Por favor, indique um email válido.");
        form_cadastro.email.focus();
        return false;
        }
    }    
    </script>

</head>z
<body>
    
<!-- Início do formulário de cadastro -->
<div class="wrapper">
        <h1>Cadastrar</h1>

   <form name="form_cadastro" method="POST" action="saveEdit.php">
    
   <div class="input-box">   
            <!-- Campo para inserir o nome -->
         <input type="text" name="nome" placeholder="Nome" value="<?php echo $nome ?>" ><br><br>

         <i class='bx bxs-user'></i>
         
     <div class="input-box">   
            <!-- Campo para inserir o email -->
            <input type="email" name="email" placeholder="Email" value="<?php echo $email ?>"><br><br>
            
            <i class='bx bxs-user'></i>

     <div class="input-box">   
            <!-- Botão de envio do formulário -->
            <input type="text" name="senha" placeholder="Senha"  value="<?php echo $senha ?>"><br><br>
            
            <i class='bx bxs-lock-alt' ></i>
            <!-- Botão de envio do formulário -->
            <div class= botao>  

            <input type="submit" value="Cadastrar" class="btn" onclick=" return validar_form()">
            </div>

            <input type="hidden" name="id" value="<?php echo $id ?>">

        
            
            
            <div class="register-link">

          <p>Cadastro <a href="login.php">Fazer login</a></p>

        </form><br>
        
        
        
       
       
    </div>

    
</body>
</html>
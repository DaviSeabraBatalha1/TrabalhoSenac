<?php
    // Inclui o arquivo de conexão ao banco de dados
    include("conexao.php");

    // Obtêm os valores do formulário enviado via POST
    $nome_usuario = $_POST['nome'];
    $email_usuario = $_POST['email'];
    $senha_usuario = $_POST['senha'];

    $query = "SELECT * FROM cadastro WHERE email = '$email_usuario'";
    $resultado = $conn -> query($query);

    if($resultado->num_rows > 0) {
        echo"
        <META HTTP-EQUIV=REFRESH CONTENT ='0;URL=http://localhost/login_proj/formulario.php'>
        <script type=\"text/javascript\">
            alert(\"Email já Cadastrado.\");
        </script>
    ";
}
    else {

    // Monta a query SQL para inserir um novo usuário no banco de dados    
    $result_usuario = "INSERT INTO cadastro (nome, email, senha ) VALUES ('$nome_usuario','$email_usuario','$senha_usuario')";

    // Executa a query no banco de dados
    $resultado_usuario = mysqli_query($conn, $result_usuario);
    // Verifica se a operação de inserção afetou alguma linha no banco de dados    
    if(mysqli_affected_rows($conn) != 0){
        //Se a operação foi bem-sucedida, redireciona para a página inicial e exibe um alerta
        echo"
        <META HTTP-EQUIV=REFRESH CONTENT ='0;URL=http://localhost/aula77777/login.php'>
        <script type=\"text/javascript\">
            alert(\"Usuário cadastrado com Sucesso.\");
        </script>
    ";
    }else{
        echo"
        <META HTTP-EQUIV=REFRESH CONTENT ='0;URL=http://localhost/aula77777/login.php'>
        <script type=\"text/javascript\">
            alert(\"O Usuário não foi cadastrado.\");
        </script>
    ";
    }
}
?>
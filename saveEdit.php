<?php
    // isset -> serve para saber se uma variável está definida
    include_once('conexao.php');
    if(isset($_POST['update']))
    {
        $id = $_POST['id'];
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        
        $sqlInsert = "UPDATE cadastro
        SET nome='$nome',senha='$senha',email='$email'
        WHERE id=$id";
        $result = $conn->query($sqlInsert);
        print_r($result);
    }
    header('Location: painel.php');

?>
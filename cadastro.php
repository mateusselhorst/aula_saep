<?php

include "db.php";

session_start();

if(empty($_SESSION["id_professor"])){
    header("Location: login.php");
    exit;
};

$register_msg = "";
if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['register'])){
    $nome = $_POST['nome'] ?? "";
    $senha = $_POST['senha'] ?? "";

    if($nome && $senha){
        $stmt = $mysqli -> prepare("INSERT INTO professores (nome, senha) VALUES (?,?,?)");
        $stmt -> bind_param("sss", $nome, $senha);
        
        if($stmt->execute()) {
            $register_msg = "Usuário cadastrado com sucesso!";
        }else{
            $register_msg = "Erro ao cadastrar novo usuário.";
        };

        $stmt->close();
    }else{
        $register = "Preencha todos os campos.";
    };
};

?>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Novo Usuário do Sistema</title>
</head>
<body>
    
    <form method="post">
        <h2>Bem-vindo, <?= $_SESSION["username"] ?>!</h2>
        <h3>Cadastro Novo Usuário</h3>
        <?php if($register_msg):  ?> <p> <?= $register_msg ?> </p> <?php endif; ?>
        <input type="text" name="nome" placeholder="Novo Usuário" required>
        <input type="password" name="senha" placeholder="Nova Senha" required>
        <button type="submit" name="register" value="1"> Cadastrar</button>
    </form>
    <p><a href="login.php">Voltar</a></p>
    
</body>
</html>
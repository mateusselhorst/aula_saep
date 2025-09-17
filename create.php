<?php
    include 'db.php';

    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        $nome = $_POST['nome'];
        $serie = $_POST['serie'];
        $quantidade_aluno = $_POST['quantidade_aluno'];

       $sql = "INSERT INTO turmas (nome,serie,quantidade_aluno) VALUES ('$nome', '$serie', '$quantidade_aluno')";

       if($conn ->query($sql) === true){
        echo "Novo registro criado com sucesso.";
       }else{
        echo "Erro" . $sql . "<br>" . $conn->error;
       }
       $conn -> close();
    }

?>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create</title>
</head>
<body>
    <form method="POST" action="create.php">
        <label for="nome">Nome da turma:</label>
        <input type="text" name="nome" required><br><br>

        <label for="quantidade_aluno">Quantidade de alunos:</label>
        <input type="number" name="quantidade_aluno" required><br><br>

        <label for="serie">Série:</label>
        <input type="number" name="serie" required><br><br>

        <input type="submit" value="Adicionar">
    </form>
    <a href="read.php">Ver registros.</a>
</body>
</html>
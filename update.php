<?php

    include 'db.php';

    $id = $_GET['id'];

    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        $nome = $_POST['nome'];
        $serie = $_POST['serie'];
        $quantidade_aluno = $_POST['quantidade_aluno'];

        $sql = "UPDATE turmas SET nome ='$nome',  serie ='$serie', quantidade_aluno = '$quantidade_aluno' WHERE id_turma = $id";

        if($conn ->query($sql) === true){
            echo "Registro editado com sucesso.";
        }else{
            echo "Erro" . $sql . "<br>" . $conn->error;
        }

        $conn -> close();
        header("Location: read.php");
        exit();
    }

    $sql = "SELECT * FROM turmas WHERE id_turma =$id";
    $result = $conn -> query($sql);
    $row = $result -> fetch_assoc();

?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
</head>
<body>
    <form action="update.php?id=<?php echo $row['id_turma'];?>" method="POST">

        <label for="nome">Nome da turma:</label>
        <input type="text" name="nome" required><br><br>

        <label for="quantidade_aluno">Quantidade de alunos:</label>
        <input type="number" name="quantidade_aluno" required><br><br>

        <label for="serie">Série:</label>
        <input type="number" name="serie" required><br><br>
    <input type="submit" value="Atualizar">

    </form>
    
</body>
</html>
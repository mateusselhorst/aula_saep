<?php
    include 'db.php';
    $id = $_GET['id'];
    $sql ="DELETE FROM turmas WHERE id_turma=$id";
    if($conn ->query($sql) === true){
        echo "Registro excluído com sucesso.";
    }else{
        echo "Erro" . $sql . "<br>" . $conn->error;
    }
    $conn -> close();
    header("Location: read.php");
    exit();
?>
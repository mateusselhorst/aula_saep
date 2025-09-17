<?php

include 'db.php';

$sql = "SELECT * FROM turmas";

$result = $conn -> query($sql);

if($result -> num_rows > 0){

    echo "<table border='1'>
        <tr>
            <th> ID </th>
            <th> Nome da turma </th>
            <th> Quantidade de Alunos </th>
            <th> Série </th>
        </tr>";
    
        while($row = $result -> fetch_assoc()){

            echo " <tr>
                        <td> {$row['id_turma']} </td>
                        <td> {$row['nome']} </td>
                        <td> {$row['quantidade_aluno']} </td>
                        <td> {$row['serie']} </td>
                        <td>
                            <a href='update.php?id={$row['id_turma']}'>Editar<a> |
                            <a href='delete.php?id={$row['id_turma']}'>Excluir</a>
                        </td>
                    </tr>
            ";
        }

    echo "</table>";
}else{
    echo "Nenhum registro encontrado.";
}
$conn -> close();
?>

<a href="create.php">Inserir novo registro.</a>
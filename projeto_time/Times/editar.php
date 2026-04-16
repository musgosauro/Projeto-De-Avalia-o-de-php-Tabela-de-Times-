<?php
    include '../conexao.php';

    $id = $_GET['id'];
    $nome = $_GET['nome'];
    $titulos = $_GET['titulos'];
    
    $sql = " UPDATE times SET nome = :nome, titulos = :titulos 
             WHERE id = :id ";

    $smt = $conexao->prepare($sql); 
    $smt->bindParam(':nome', $nome);
    $smt->bindParam(':titulos', $titulos);
    $smt->bindParam(':id', $id);

    $smt->execute();

    header('Location:index.php');
?>
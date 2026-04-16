<?php

    include '../conexao.php';

    $nome = $_GET['nome'];
    $titulos = $_GET['titulos'];

    $sql = " INSERT INTO times (nome, titulos) 
             VALUES (:nome, :titulos) ";

    $smt = $conexao->prepare($sql); 
    $smt->bindParam(':nome', $nome);
    $smt->bindParam(':idade', $titulos);

    $smt->execute();

    header('Location:index.php');

?>
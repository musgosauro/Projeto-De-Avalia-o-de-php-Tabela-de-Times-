<?php

    include '../conexao.php';

    $id = $_GET['id'];

    $sql = "DELETE FROM times WHERE id =:id ";
    $smt = $conexao->prepare($sql);
    $smt->bindParam(':id', $id);

    $smt->query();
    
    header('Location:index.php');

?>
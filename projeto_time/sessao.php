<?php

    session_start();
    if(!isset($_SESSION) || $_SESSION['logado'] == false) {
        header('Location:index.php');
        exit;
    } 

    echo "bem vindo " . $_SESSION['login'];
    echo "<br><a href='../logout.php'>Sair</a>";

?>
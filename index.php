<?php
    //nomedevariavel = 'valor';
    define('pg', 'http://localhost/projeto_integrador');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        include ("menu.php");
    ?>

    <?php
        $url = (isset($_GET['url'])) ? $_GET['url'] : '';

        $explode = explode('/', $url);

        $paginas = array('home', 'produtos', 'servicos');

        // se não foi passado nenhum parâmetro na URL, então a página home será carregada
        if (isset($explode[0]) && $explode[0] == '') {
            include "home.php";
        } elseif ($explode[0] != '') {
            if (isset($explode[0]) && in_array($explode[0], $paginas)) {
                include $explode[0].".php"; 
            } else {
                include "home.php"; 
            }
        }
    ?>

    </body>
</html>
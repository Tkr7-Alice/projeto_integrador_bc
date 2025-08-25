<?php
    $url = ( isset($_GET['url'])) ? $_GET['url'] : '';
    $explode = explode('/', $url);
   
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página de produtos</title>
</head>
<body>
    <h1>Produtos</h1>
    <p>Esta é a página de produtos.</p>
    
    <?php
        // Aqui você pode adicionar mais conteúdo ou lógica relacionada aos produtos
    ?>
</body>
</html>
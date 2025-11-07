<?php
    require "src/conexao-bd.php";
    require "src/Modelo/Produto.php";
    require "src/Repositorio/ProdutoRepositorio.php";

    $produtosRepositorio = new ProdutoRepositorio($pdo);
    $dadosCelulares = $produtosRepositorio->opcoesCelular();
    $dadosPerifericos = $produtosRepositorio->opcoesPerifericos();



    error_reporting(E_ALL);
    ini_set('display_errors', 1);


?>

<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" href="img/icone-techwave.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Techwave</title>
</head>
<body>
    <main>
        <section class="container-banner">
            <div class="container-texto-banner">
                <img src="img/logo-techwave.png" class="logo" alt="logo-techwave">
            </div>
        </section>
         <h2>Catálogo de Eletrônicos</h2>

        <section class="container-celular">
            <div class="container-celular-titulo">
                <h3>Smartphones</h3>
                <img class="ornaments" src="img/ornamento.png" alt="ornaments">
            </div>
            <div class="container-celular-produtos">
                <?php foreach ($dadosCelulares as $celular):?>
                <div class="container-produto">
                    <div class="container-foto">
                        <img src="<?= $celular->getImagemDiretorio()?>">
                    </div>
                    <p><?= $celular->getNome()?></p>
                    <p><?= $celular->getDescricao()?></p>
                    <p><?= $celular->getPrecoFormatado() ?></p>eco(), 2)?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="container-periferico">
            <div class="container-periferico-titulo">
                <h3>Periféricos e Acessórios</h3>
                <img class="ornaments" src="img/ornamento.png" alt="ornaments">
            </div>
            <div class="container-periferico-produtos">
                <?php foreach ($dadosPerifericos as $perifericos): ?>
                <div class="container-produto">
                    <div class="container-foto">
                        <img src="<?= $perifericos->getImagemDiretorio()?>">
                    </div>
                    <p><?= $perifericos->getNome() ?></p>
                    <p><?= $perifericos->getDescricao() ?></p>
                    <p><?= $perifericos->getPrecoFormatado() ?></p>?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
</body>
</html>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Bear - SériesCult</title>
    <link rel="stylesheet" type="text/css" href="../styles.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎬</text></svg>">
</head>

<body class="imagemsecond">
    <header>
        <div class="cabecalhoindex">
            <h1><?php echo "SériesCult"; ?></h1>
            <nav>
                <ul>
                    <li><a class="botao" href="../index.php"><?php echo "Página Principal"; ?></a></li>
                    <li>
                        <div class="dropdown">
                            <button class="botao dropdown-button"><?php echo "Categorias"; ?></button>
                            <div class="dropdown-content">
                                <a href="../paginas/acao.php"><?php echo "Ação"; ?></a>
                                <a href="../paginas/aventura.php"><?php echo "Aventura"; ?></a>
                                <a href="../paginas/baseado_em_fatos_reais.php"><?php echo "Fatos Reais"; ?></a>
                                <a href="../paginas/comedia.php"><?php echo "Comédia"; ?></a>
                                <a href="../paginas/crime.php"><?php echo "Crime"; ?></a>
                                <a href="../paginas/drama.php"><?php echo "Drama"; ?></a>
                                <a href="../paginas/romance.php"><?php echo "Romance"; ?></a>
                                <a href="../paginas/tecnologia_e_ficcao_cientifica.php"><?php echo "Ficção científica"; ?></a>
                                <a href="../paginas/terror.php"><?php echo "Terror"; ?></a>
                                <a href="../paginas/suspense.php"><?php echo "Suspense"; ?></a>
                            </div>
                        </div>
                    </li>
                    <li><a class="botao" href="../contato.php"><?php echo "Contato"; ?></a></li>
                    <li><a class="botao" href="../sobre.php"><?php echo "Sobre Nós"; ?></a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <section>
            <h2 class="titulo"><?php echo "THE BEAR"; ?></h2>
            <p></p>
        </section>
        <section>
            <div class="section">
                <img class="imagemPrincipal" src="ourso.jpg" alt="Poster de The Bear">
                <div class="content">
                    <img class="imagemSecundaria" src="oursorotten.jpg" alt="Poster de rotten">
                    <p class="texto">
                        <?php echo "Em The Bear, Carmen Berzatto herda um restaurante em Chicago e luta para transformá-lo em um sucesso. Ele enfrenta desafios com a ajuda de sua equipe e explora suas vidas pessoais na indústria alimentícia. A série trata de ambições profissionais, o estresse do restaurante e tensões familiares após o suicídio de seu irmão. Questões de comida, família e relações na equipe de cozinha são temas centrais, enquanto Carmy busca elevar o restaurante e a si mesmo, transformando a equipe em uma nova família."; ?>
                    </p>
                </div>
            </div>
        </section>
    </main>
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Ranking de Melhores Séries</p>
    </footer>
    <script src="../script.js"></script>
</body>

</html>


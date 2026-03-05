<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crime - SériesCult</title>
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
                                <a href="acao.php"><?php echo "Ação"; ?></a>
                                <a href="aventura.php"><?php echo "Aventura"; ?></a>
                                <a href="baseado_em_fatos_reais.php"><?php echo "Fatos Reais"; ?></a>
                                <a href="comedia.php"><?php echo "Comédia"; ?></a>
                                <a href="crime.php"><?php echo "Crime"; ?></a>
                                <a href="drama.php"><?php echo "Drama"; ?></a>
                                <a href="romance.php"><?php echo "Romance"; ?></a>
                                <a href="tecnologia_e_ficcao_cientifica.php"><?php echo "Ficção científica"; ?></a>
                                <a href="terror.php"><?php echo "Terror"; ?></a>
                                <a href="suspense.php"><?php echo "Suspense"; ?></a>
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
            <h2 class="principal"><?php echo "Séries em Destaque"; ?></h2>
            <p class="textsumario">
                <?php echo "Bem-vindo ao seu destino para as séries de crime mais emocionantes."; ?>
            </p>
        </section>
        <section>
            <h2 class="principal"><?php echo "Gênero: Crime"; ?></h2>
            <ul>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "Suits"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "Mike Ross é um garoto que abandonou a faculdade de direito mas, brilhante como é, consegue uma entrevista com o respeitado Harvey Specter, um dos melhores advogados de Manhattan."; ?>
                        </p>
                    </div>
                </li>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "Better Call Saul"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "Série derivada do sucesso Breaking Bad, é ambientada seis anos antes de Saul Goodman conhecer Walter White."; ?>
                        </p>
                    </div>
                </li>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "The Good Wife"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "Alicia passa por uma humilhação pública quando seu marido é envolvido em um escândalo sexual e político."; ?>
                        </p>
                    </div>
                </li>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "American Crime Story"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "Série em formato antológico, em que cada temporada conta uma história independente, baseada em algum crime real."; ?>
                        </p>
                    </div>
                </li>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "O Inocente"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "A história de Mateo que, há nove anos, interveio em uma briga e acabou se tornando um assassino."; ?>
                        </p>
                    </div>
                </li>
            </ul>
        </section>
    </main>
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Ranking de Melhores Séries</p>
    </footer>
    <script src="../script.js"></script>
</body>

</html>


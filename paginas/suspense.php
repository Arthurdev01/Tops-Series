<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suspense - SériesCult</title>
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
                <?php echo "Bem-vindo ao seu destino para as séries de suspense mais emocionantes."; ?>
            </p>
        </section>
        <section>
            <h2 class="principal"><?php echo "Gênero: Suspense"; ?></h2>
            <ul>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "Prison Break"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "Após a prisão de Lincoln Burrows, condenado por um crime que não cometeu, o engenheiro Michael Scofield bola um plano para tirar o irmão da cadeia."; ?>
                        </p>
                    </div>
                </li>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "House of Cards"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "Frank Underwood é um astuto congressista norte-americano que é traído pelo presidente que ele ajudou a eleger."; ?>
                        </p>
                    </div>
                </li>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "Lista Negra"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "Raymond Reddington é um dos criminosos mais procurados pelo FBI que decide se entregar misteriosamente, oferecendo uma lista de nomes importantes da comunidade do crime."; ?>
                        </p>
                    </div>
                </li>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "Criminal Minds"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "A BAU é uma subdivisão do FBI que usa técnicas de perfilamento para resolver crimes em série e de natureza extremamente violenta."; ?>
                        </p>
                    </div>
                </li>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "Orphan Black"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "Sarah Manning assume a identidade de uma suicida e descobre que é parte de um experimento envolvendo clones."; ?>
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


<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terror - SériesCult</title>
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
                <?php echo "Bem-vindo ao seu destino para as séries de terror mais assustadoras."; ?>
            </p>
        </section>
        <section>
            <h2 class="principal"><?php echo "Gênero: Terror"; ?></h2>
            <ul>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "Scream"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "Depois de um incidente de cyber-bullying resultar em um assassinato brutal, a violência reacende a memória de uma série de assassinatos que ocorreram no passado em Lakewood."; ?>
                        </p>
                    </div>
                </li>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "The Walking Dead"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "Em The Walking Dead, depois de ser baleado e passar meses em coma, o xerife Rick Grimes acorda sozinho em um mundo tomadas por zumbis."; ?>
                        </p>
                    </div>
                </li>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "Outcast"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "Kyle Barnes é um rapaz que, desde a infância, vem sendo alvo de possessões demoníacas. Agora, ele está determinado a descobrir a verdade sobre a maldição."; ?>
                        </p>
                    </div>
                </li>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "American Horror Story"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "American Horror Story é uma série antológica de terror que a cada temporada explora novos contos aterrorizantes."; ?>
                        </p>
                    </div>
                </li>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "O Exorcista"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "Dois padres de diferentes backgrounds se encontram quando precisam lidar com o caso de possessão demoníaca que aflige uma família."; ?>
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


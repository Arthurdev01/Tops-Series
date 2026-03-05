<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ficção Científica - SériesCult</title>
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
                <?php echo "Bem-vindo ao seu destino para as séries de ficção científica mais emocionantes."; ?>
            </p>
        </section>
        <section>
            <h2 class="principal"><?php echo "Gênero: Ficção Científica"; ?></h2>
            <ul>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "Stranger Things"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "Situada no início dos anos 1980, Stranger Things se passa na cidade rural fictícia de Hawkins, Indiana. Quando Will Byers, um menino de 12 anos, desaparece misteriosamente, seus melhores amigos decidem procurá-lo, mas as investigações acabam levando o grupo em direção aos experimentos secretos do governo e a Eleven."; ?>
                        </p>
                    </div>
                </li>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "Doctor Who"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "O Doutor é um Senhor do Tempo - um alien de um planeta distante que tem dois corações e aproximadamente 900 anos. Em sua nave espacial, a TARDIS, ele atravessa as barreiras do espaço e do tempo lutando contra inimigos e criando aventuras com seus companheiros."; ?>
                        </p>
                    </div>
                </li>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "Gotham"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "Antes de Batman, a cidade de Gotham já existia. James Gordon é um detetive iniciante com a missão de solucionar o caso do assassinato dos bilionários Thomas e Martha Wayne."; ?>
                        </p>
                    </div>
                </li>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "The Mandalorian"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "Acompanhei a história de Din Djarin, um guerreiro solitário que trabalha como caçador de recompensas,'em uma jornada pelos territórios esquecidos da galáxia após a queda do Império."; ?>
                        </p>
                    </div>
                </li>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "Black Mirror"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "Em Black Mirror, cada episódio apresenta uma história diferente explorando um mundo de alta tecnologia e as sensações do mal-estar contemporâneo, onde os princípios morais da humanidade colidem com as inovações tecnológicas."; ?>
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


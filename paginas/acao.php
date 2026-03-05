<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ação - SériesCult</title>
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
                <?php echo "Bem-vindo ao seu destino para as séries de ação mais emocionantes. Nossas avaliações rigorosas levam em consideração elementos como enredo, atuação, direção e popularidade, garantindo que você descubra as melhores séries do gênero. Explore as séries de ação mais destacadas:"; ?>
            </p>
        </section>
        <section>
            <h2 class="principal"><?php echo "Gênero: Ação"; ?></h2>
            <ul>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "Sherlock"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "Uma das melhores séries do gênero, Sherlock mostra como seria a rotina do icônico investigador caso vivesse nos dias atuais. O detetive é vivido por Benedict Cumberbatch, conhecido por seu papel no filme de super herói Dr. Estranho. Já o seu Watson é vivido aqui por Martin Freeman, também astro de O Hobbit, uma das melhores trilogias de filmes para maratonar. Por outro lado, o humor sarcástico do personagem original não se perdeu, assim como os mistérios aparentemente insolúveis. Claro, não falta ação e perseguições de tirar o fôlego!"; ?>
                        </p>
                    </div>
                </li>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "The Boys"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "Um dos principais seriados de ação da rival Amazon Prime Video, The Boys traz uma visão mais pessimista sobre a existência de super-heróis em nossa sociedade. Inspirada em uma história em quadrinhos, a paródia acompanha um grupo de indivíduos cujo objetivo é acabar com os super indivíduos. Mas são eles super vilões? Não necessariamente. Todos eles foram, de alguma forma, vitimado pelas ações inconsequentes desses super heróis."; ?>
                        </p>
                    </div>
                </li>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "Jack Ryan"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "Misturando espionagem e muita ação com explosões, Jack Ryan é um dos seriados de ação para quem curte filmes ao estilo Missão Impossível. A série segue o protagonista que dá nome ao seriado, um analista da CIA que descobre transações bancárias suspeitas e precisará sair do escritório e frustrar planos de ataques terroristas em campo."; ?>
                        </p>
                    </div>
                </li>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "Peaky Blinders"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "Se gosta de assistir séries de época, Peaky Blinders tem a boa mistura de referência passadas, sem perder o ritmo da ação. Protagonizado por Cillian Murphy, a série acompanha a gangue britânica que dá nome ao seriado. Vale lembrar que a gangue existiu e dominou as ruas de Londres na primeira metade do século passado. Seu crescimento, motivações e história da gangue é contada ao longo de suas seis temporadas."; ?>
                        </p>
                    </div>
                </li>
                <li class="expansivel">
                    <a class="botao" href="#"><?php echo "Demolidor"; ?></a>
                    <div class="subaba">
                        <p class="sinopse"><strong>SINOPSE & INFO</strong></p>
                        <p class="texto">
                            <?php echo "A primeira série da Marvel com a Netflix, Demolidor se mantém como uma das melhores opções entre os seriados de ação. Sem tantos exageros quanto os filmes da Marvel, a série se destacou pelo realismo de seus combates e os complexos debates emocionais do herói conhecido como o Homem Sem Medo. Mas a série não se focou apenas na psicologia de seu protagonista, mas também na de seu antagonista, vivido brilhantemente por Vincent D'Onofrio. Acompanhando a vida do advogado cego Matt Murdock, o seriado mostra a origem de seus super poderes, como ele foi treinado em artes marciais e suas motivações para combating o crime também fora dos tribunais. A série conta com três temporadas."; ?>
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


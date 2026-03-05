<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SériesCult - Ranking de Melhores Séries</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎬</text></svg>">
</head>

<body>
    <header>
        <div class="cabecalhoindex">
            <h1>SériesCult</h1>
            <nav>
                <ul>
                    <li><a class="botao" href="index.php">Início</a></li>
                    <li>
                        <div class="dropdown">
                            <button class="botao dropdown-button">Categorias</button>
                            <div class="dropdown-content">
                                <a href="paginas/acao.php">Ação</a>
                                <a href="paginas/aventura.php">Aventura</a>
                                <a href="paginas/baseado_em_fatos_reais.php">Fatos Reais</a>
                                <a href="paginas/comedia.php">Comédia</a>
                                <a href="paginas/crime.php">Crime</a>
                                <a href="paginas/drama.php">Drama</a>
                                <a href="paginas/romance.php">Romance</a>
                                <a href="paginas/tecnologia_e_ficcao_cientifica.php">Ficção Científica</a>
                                <a href="paginas/terror.php">Terror</a>
                                <a href="paginas/suspense.php">Suspense</a>
                            </div>
                        </div>
                    </li>
                    <li><a class="botao" href="contato.php">Contato</a></li>
                    <li><a class="botao" href="sobre.php">Sobre</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section>
            <div class="text-center">
                <h2 class="principal">Bem-vindo ao SériesCult</h2>
                <p class="textsumario">
                    Descobra as melhores séries de todos os tempos. Nosso ranking apresenta as obras mais aclamadas
                    pela crítica e amadas pelo público em diversos gêneros. Seja você fã de dramas envolventes, 
                    comédias hilariantes ou séries de ação intensa, você encontrará sua próxima grande descoberta aqui.
                </p>
            </div>
        </section>

        <section>
            <div class="text-center">
                <h2 class="principal">As 10 Séries Mais Assistidas de Todos os Tempos</h2>
            </div>

            <div class="series-grid">
                <?php
                $series = array(
                    array(
                        "nome" => "Scavengers Reign",
                        "url" => "pagina/scavengersreign.php",
                        "imagem" => "pagina/scavengersreign.jpg",
                        "tomatometro" => "100%",
                        "audience" => "95%"
                    ),
                    array(
                        "nome" => "One Piece",
                        "url" => "pagina/onepiece.php",
                        "imagem" => "pagina/onepiece.jpg",
                        "tomatometro" => "94%",
                        "audience" => "96%"
                    ),
                    array(
                        "nome" => "The Sopranos",
                        "url" => "pagina/familiasoprano.php",
                        "imagem" => "pagina/familiasoprano.jpg",
                        "tomatometro" => "99%",
                        "audience" => "92%"
                    ),
                    array(
                        "nome" => "Dear Mama",
                        "url" => "pagina/dearmama.php",
                        "imagem" => "pagina/dearmama.jpg",
                        "tomatometro" => "85%",
                        "audience" => "95%"
                    ),
                    array(
                        "nome" => "The Bear",
                        "url" => "pagina/ourso.php",
                        "imagem" => "pagina/ourso.jpg",
                        "tomatometro" => "99%",
                        "audience" => "92%"
                    ),
                    array(
                        "nome" => "Fleabag",
                        "url" => "pagina/fleabag.php",
                        "imagem" => "pagina/fleabag.jpg",
                        "tomatometro" => "100%",
                        "audience" => "95%"
                    ),
                    array(
                        "nome" => "Freaks and Geeks",
                        "url" => "pagina/freaksandgeeks.php",
                        "imagem" => "pagina/freaksandgeeks.jpg",
                        "tomatometro" => "99%",
                        "audience" => "92%"
                    ),
                    array(
                        "nome" => "Mad Men",
                        "url" => "pagina/madmen.php",
                        "imagem" => "pagina/madmen.jpg",
                        "tomatometro" => "94%",
                        "audience" => "96%"
                    ),
                    array(
                        "nome" => "The Wire",
                        "url" => "pagina/thewire.php",
                        "imagem" => "pagina/thewire.jpg",
                        "tomatometro" => "99%",
                        "audience" => "92%"
                    ),
                    array(
                        "nome" => "Breaking Bad",
                        "url" => "pagina/breakingbed.php",
                        "imagem" => "pagina/breakingbed.jpg",
                        "tomatometro" => "99%",
                        "audience" => "92%"
                    )
                );

                foreach ($series as $serie) {
                    echo '
                    <div class="card">
                        <div class="card-image">
                            <img src="' . htmlspecialchars($serie["imagem"]) . '" 
                                 alt="Poster ' . htmlspecialchars($serie["nome"]) . '">
                        </div>
                        <div class="card-content">
                            <h3 class="card-title">' . htmlspecialchars($serie["nome"]) . '</h3>
                            <div class="card-rating">
                                <div class="rating-item">
                                    <span class="rating-label">Crítica</span>
                                    <span class="rating-value">' . $serie["tomatometro"] . '</span>
                                </div>
                                <div class="rating-item">
                                    <span class="rating-label">Público</span>
                                    <span class="rating-value">' . $serie["audience"] . '</span>
                                </div>
                            </div>
                            <a href="' . htmlspecialchars($serie["url"]) . '" class="botao">Ver Detalhes</a>
                        </div>
                    </div>
                    ';
                }
                ?>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> SériesCult - Seu Ranking de Séries Favoritas</p>
    </footer>
    <script src="script.js"></script>
</body>

</html>

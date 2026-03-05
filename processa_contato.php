<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato Enviado - SériesCult</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎬</text></svg>">
</head>

<body>
    <header>
        <div class="cabecalhoindex">
            <h1><?php echo "SériesCult"; ?></h1>
            <nav>
                <ul>
                    <li><a class="botao" href="index.php"><?php echo "Página Principal"; ?></a></li>
                    <li>
                        <div class="dropdown">
                            <button class="botao dropdown-button"><?php echo "Categorias"; ?></button>
                            <div class="dropdown-content">
                                <a href="paginas/acao.php"><?php echo "Ação"; ?></a>
                                <a href="paginas/aventura.php"><?php echo "Aventura"; ?></a>
                                <a href="paginas/baseado_em_fatos_reais.php"><?php echo "Fatos Reais"; ?></a>
                                <a href="paginas/comedia.php"><?php echo "Comédia"; ?></a>
                                <a href="paginas/crime.php"><?php echo "Crime"; ?></a>
                                <a href="paginas/drama.php"><?php echo "Drama"; ?></a>
                                <a href="paginas/romance.php"><?php echo "Romance"; ?></a>
                                <a href="paginas/tecnologia_e_ficcao_cientifica.php"><?php echo "Ficção científica"; ?></a>
                                <a href="paginas/terror.php"><?php echo "Terror"; ?></a>
                                <a href="paginas/suspense.php"><?php echo "Suspense"; ?></a>
                            </div>
                        </div>
                    </li>
                    <li><a class="botao" href="contato.php"><?php echo "Contato"; ?></a></li>
                    <li><a class="botao" href="sobre.php"><?php echo "Sobre Nós"; ?></a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <section>
            <h2 class="principal"><?php echo "Contato Recebido"; ?></h2>
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $nome = $_POST["nome"];
                $email = $_POST["email"];
                $mensagem = $_POST["mensagem"];
                echo "<p class='cor-do-texto'>Obrigado, $nome! Sua mensagem foi recebida com sucesso.</p>";
            } else {
                echo "<p>Erro ao processar o formulário.</p>";
            }
            ?>
        </section>
    </main>
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Ranking de Melhores Séries</p>
    </footer>
    <script src="script.js"></script>
</body>

</html>


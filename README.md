# 🎬 SériesCult - Seu Ranking de Séries Favoritas

[![PHP Version](https://img.shields.io/badge/PHP-7.0%2B-blue.svg)](https://www.php.net/)
[![HTML5](https://img.shields.io/badge/HTML5-E34F26.svg?&logo=html5&logoColor=white)](https://developer.mozilla.org/pt-BR/docs/Web/HTML)
[![CSS3](https://img.shields.io/badge/CSS3-1572B6.svg?&logo=css3&logoColor=white)](https://developer.mozilla.org/pt-BR/docs/Web/CSS)
[![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E.svg?&logo=javascript&logoColor=black)](https://developer.mozilla.org/pt-BR/docs/Web/JavaScript)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

> Um site interativo de ranking de séries de TV, apresentando as obras mais aclamadas pela crítica e amadas pelo público em diversas categorias.

## 📱 Visualização do Projeto

O **SériesCult** é uma plataforma web completa para descobrir e explorar as melhores séries de todos os tempos. Com uma interface moderna e responsiva, você pode navegar por categorias, visualizar ratings detalhados e encontrar sua próxima série favorita.

![Preview](https://via.placeholder.com/800x400?text=S%C3%A9riesCult+Preview)

## ✨ Características Principais

| Feature | Descrição |
|---------|-----------|
| 📺 **10 Séries em Destaque** | As séries mais assistidas e aclamadas de todos os tempos |
| 🏷️ **10 Categorias** | Ação, Aventura, Comédia, Crime, Drama, Ficção Científica, Fatos Reais, Romance, Suspense e Terror |
| ⭐ **Ratings Detalhados** | Notas do Rotten Tomatoes (Crítica) e Audience Score (Público) |
| 📧 **Sistema de Contato** | Formulário funcional para mensagens dos visitantes |
| 📱 **Design Responsivo** | Interface adaptável para mobile, tablet e desktop |
| 🎨 **UI Moderna** | Layout limpo, intuitivo e visualmente atrativo |

## 🗂️ Estrutura do Projeto

```
site_serie.php/
│
├── 📄 Arquivos Principais
│   ├── index.php                 # Página inicial com ranking
│   ├── contato.php              # Página de contato
│   ├── processa_contato.php     # Processamento do formulário
│   ├── sobre.php                # Página sobre o projeto
│   ├── styles.css               # Estilos globais
│   ├── script.js                # Scripts JavaScript
│   ├── README.md                # Documentação do projeto
│   │
│   ├── 📂 pagina/               # Páginas individuais das séries
│   │   ├── breakingbed.php      # Breaking Bad
│   │   ├── dearmama.php         # Dear Mama
│   │   ├── familiasoprano.php   # The Sopranos
│   │   ├── fleabag.php          # Fleabag
│   │   ├── freaksandgeeks.php   # Freaks and Geeks
│   │   ├── madmen.php           # Mad Men
│   │   ├── onepiece.php         # One Piece
│   │   ├── ourso.php            # The Bear
│   │   ├── scavengersreign.php  # Scavengers Reign
│   │   └── thewire.php          # The Wire
│   │
│   └── 📂 paginas/              # Páginas de categorias
│       ├── acao.php             # Ação
│       ├── aventura.php         # Aventura
│       ├── baseado_em_fatos_reais.php  # Fatos Reais
│       ├── comedia.php          # Comédia
│       ├── crime.php            # Crime
│       ├── drama.php            # Drama
│       ├── romance.php          # Romance
│       ├── suspense.php         # Suspense
│       ├── tecnologia_e_ficcao_cientifica.php  # Ficção Científica
│       └── terror.php           # Terror
│
└── 🖼️ Recursos Visuais
    ├── backimage.jpg            # Imagem de fundo
    ├── image.jpg                # Imagem principal
    └── pagina/                  # Posters das séries
```

## 🚀 Como Executar o Projeto

### Pré-requisitos

- **PHP 7.0 ou superior**
- **Navegador web moderno** (Chrome, Firefox, Edge, Safari)
- **XAMPP** (opcional, para ambiente de desenvolvimento)

### Método 1: PHP Built-in Server (Recomendado)

```bash
# 1. Navegue até a pasta do projeto
cd caminho/para/site_serie.php

# 2. Inicie o servidor PHP
php -S localhost:8000

# 3. Acesse no navegador
http://localhost:8000
```

### Método 2: XAMPP

```bash
# 1. Instale o XAMPP (https://www.apachefriends.org/)

# 2. Copie a pasta do projeto para o diretório htdocs
# Windows: C:\xampp\htdocs\site_serie.php
# Linux/Mac: /opt/lampp/htdocs/site_serie.php

# 3. Inicie o Apache pelo painel do XAMPP

# 4. Acesse no navegador
http://localhost/site_serie.php
```

## 🎯 Séries em Destaque

### Top 10 Melhores Séries

| # | Série | Gênero | Crítica | Público |
|---|-------|--------|---------|---------|
| 1 | 🦎 Scavengers Reign | Ficção Científica/Aventura | 100% | 95% |
| 2 | ⚓ One Piece | Anime/Aventura | 94% | 96% |
| 3 | 🍝 The Sopranos | Drama/Crime | 99% | 92% |
| 4 | 🎤 Dear Mama | Drama | 85% | 95% |
| 5 | 🐻 The Bear | Comédia/Drama | 99% | 92% |
| 6 | 🦊 Fleabag | Comédia/Drama | 100% | 95% |
| 7 | 🎭 Freaks and Geeks | Drama/Comédia | 99% | 92% |
| 8 | 📺 Mad Men | Drama | 94% | 96% |
| 9 | 🔍 The Wire | Crime/Drama | 99% | 92% |
| 10 | 💎 Breaking Bad | Crime/Drama | 99% | 92% |

## 🛠️ Tecnologias Utilizadas

### Backend
- **PHP 7.0+** - Linguagem de programação server-side

### Frontend
- **HTML5** - Estrutura semântica
- **CSS3** - Estilização e layout responsivo
- **JavaScript** - Interatividade

### Ferramentas
- **XAMPP** - Servidor local
- **VS Code** - Editor de código

## 📋 Funcionalidades Implementadas

### ✅ Sistema de Navegação
- [x] Menu principal com links para todas as páginas
- [x] Dropdown de categorias
- [x] Navegação responsiva

### ✅ Exibição de Séries
- [x] Cards com posters das séries
- [x] Ratings do Rotten Tomatoes (Crítica)
- [x] Audience Score (Público)
- [x] Links para páginas de detalhes

### ✅ Sistema de Categorias
- [x] 10 categorias diferentes
- [x] Abas expansíveis
- [x] Organização por gênero

### ✅ Contato
- [x] Formulário de contato
- [x] Validação de dados
- [x] Processamento de mensagens

### ✅ Recursos Adicionais
- [x] Footer com ano dinâmico
- [x] Design responsivo (mobile-friendly)
- [x] Ícones e emojis
- [x] Página Sobre

## 📞 Configuração do Formulário de Contato

O arquivo `processa_contato.php` processa as mensagens enviadas pelo formulário. Para habilitar o envio de e-mails:

```php
<?php
// Configuração de envio de e-mail
$destinatario = "seu-email@exemplo.com";
$assunto = "Contato pelo site SériesCult";
$mensagem = "Nome: " . $_POST['nome'] . "\n";
$mensagem .= "Email: " . $_POST['email'] . "\n";
$mensagem .= "Mensagem: " . $_POST['mensagem'];

mail($destinatario, $assunto, $mensagem);
?>
```

## 🤝 Como Contribuir

1. **Fork** este repositório
2. Crie uma branch para sua feature (`git checkout -b feature/nova-feature`)
3. Commit suas mudanças (`git commit -am 'Adiciona nova feature'`)
4. Push para a branch (`git push origin feature/nova-feature`)
5. Crie um novo **Pull Request**

## 📄 Licença

Este projeto está sob a licença MIT. Veja o arquivo [LICENSE](LICENSE) para mais detalhes.

## 📊 Status do Projeto

![GitHub repo size](https://img.shields.io/github/repo-size/seu-usuario/site_serie.php)
![GitHub last commit](https://img.shields.io/github/last-commit/seu-usuario/site_serie.php)
![GitHub stars](https://img.shields.io/github/stars/seu-usuario/site_serie.php)

---

## 📬 Contato

💬 Tem sugestões ou encontrou algum problema?

Acesse a página de contato do site ou contribua diretamente no projeto!

---

**Desenvolvido com ❤️ por SériesCult**

**Última Atualização**: Janeiro de 2025
**Versão**: 1.1.0


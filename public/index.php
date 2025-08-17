<?php
// Define o fuso horário para São Paulo
date_default_timezone_set('America/Sao_Paulo');

// Inclui os arquivos necessários para conexão com banco e logging
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Core/logger/Logger.php';

// Instancia a conexão com o banco e o logger
$db = new Database();
$logger = new Logger($db);

// Captura a rota e o método HTTP da requisição
$route = $_SERVER['REQUEST_URI'] ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Registra o acesso no log
$logger->logRequest("Acesso à rota {$route} via método {$method}");

// Define idioma padrão e monta URL da API
$idiomaPadrao = 'pt';
$apiUrl = "http://localhost/projeto-starwars/public/api/filmes.php?lang={$idiomaPadrao}";

// Faz requisição à API de filmes
$response = @file_get_contents($apiUrl);

// Verifica se houve erro na requisição
if ($response === false) {
    $err = error_get_last();
    die("Erro ao acessar API: " . ($err['message'] ?? 'unknown'));
}

// Decodifica resposta JSON da API
$films = json_decode($response, true);

// Verifica se há filmes retornados
if (empty($films)) {
    die("Nenhum filme encontrado.");
}

// Ordena os filmes por número do episódio
usort($films, function($a, $b) {
    return $a['episode_id'] <=> $b['episode_id'];
});
?>


<!doctype html>
<html lang="pt-BR">
<head>
  <!-- Metadados básicos -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Star Wars - Filmes</title>

  <!-- Bootstrap e jQuery -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

  <!-- Estilos personalizados -->
  <style>
    /* Estilo geral do body com imagem de fundo e overlay escuro */
    body {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      overflow-x: hidden;
      background: url('assets/img/tela-1.jpg') no-repeat center center fixed;
      background-size: cover;
      color: #fff;
    }
    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.6);
      z-index: -1;
    }

    /* Centraliza botão quando há apenas um card */
    #filmesContainer.center-single {
      justify-content: center;
    }

    /* Barra de busca fixa no topo */
    .fixed-search {
      position: sticky;
      top: 0;
      z-index: 10;
      background-color: transparent;
      padding: 1rem 0;
    }

    /* Conteúdo principal ocupa o restante da tela */
    .main-content {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    /* Estilo dos cards */
    .card.bg-secondary {
      background: linear-gradient(180deg,#2b3038 0%, #1f2226 100%);
    }
     .card-img-top {
     max-height: 300px;
     width: 100%;
     height: 300px;
     object-fit: fill;   /* força ocupar tudo */
    }

    .card {
      transition: transform .22s ease, box-shadow .22s ease;
      will-change: transform;
      border: 0;
      overflow: hidden;
    }
    .card:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: 0 18px 40px rgba(0,0,0,.55);
    }

    /* Estilo do botão de detalhes */
    .card .btn-warning {
      background: #f0b90b;
      border: none;
      color: #111;
      font-weight: 600;
      padding: 4px 5px;
      font-size: 1.2rem;
      display: inline-block;
      width: 250px;
      margin: 0 auto;
      height: 30px;
      line-height: 1.2;
      border-radius: 4px;
    }

    /* Sombra no emoji do título */
    .title-emoji {
      filter: drop-shadow(0 1px 2px rgba(0,0,0,.6));
    }
  </style>
</head>

<body>
  <!-- Container principal -->
  <div class="container py-3 main-content">

    <!-- Seletor de idioma -->
    <div class="d-flex justify-content-end mb-5">
      <select id="languageSelector" class="form-select form-select-sm" style="max-width: 150px; margin-top: 12px;">
        <option value="pt">Português</option>
        <option value="en">English</option>
      </select>
    </div>

    <!-- Título da página -->
    <h1 id="tituloPagina" class="text-center mb-4 title-emoji">📽️ <small class="text-warning">Saga</small> Star Wars</h1>

    <!-- Campo de busca -->
    <div class="mb-4 d-flex justify-content-center fixed-search">
      <div class="input-group" style="max-width: 500px; width: 100%;">
        <input type="text" id="searchInput" class="form-control text-center" placeholder="Buscar filme por nome...">
        <button id="searchBtn" class="btn btn-warning">🔍 Buscar</button>
      </div>
    </div>

    <!-- Container dos cards de filmes -->
    <div id="filmesContainer" class="row gy-3"></div>
  </div>


  <!-- Script principal -->
  <script>
    // Dados dos filmes vindos do PHP
    const filmesOriginais = <?php echo json_encode($films); ?>;

    // Textos em português e inglês
    const textos = {
      pt: {
        tituloPagina: "📽️ Saga Star Wars",
        buscarPlaceholder: "Buscar filme por nome...",
        botaoBuscar: "🔍 Buscar",
        episodio: "Episódio",
        diretor: "Diretor",
        detalhes: "Ver detalhes",
        nenhumFilme: "Nenhum filme encontrado.",
        erro: "Erro ao carregar filmes."
      },
      en: {
        tituloPagina: "📽️ Star Wars Saga",
        buscarPlaceholder: "Search movie by name...",
        botaoBuscar: "🔍 Search",
        episodio: "Episode",
        diretor: "Director",
        detalhes: "View details",
        nenhumFilme: "No movies found.",
        erro: "Error loading movies."
      }
    };

    let idiomaAtual = 'pt';

    // Aplica idioma selecionado
    function aplicarIdioma(idioma) {
      idiomaAtual = idioma;
      const t = textos[idioma];

      // Atualiza título da página
      if (idioma === 'pt') {
        $('#tituloPagina').html('📽️ Saga <span class="text-warning">Star Wars</span>');
      } else {
        $('#tituloPagina').html('📽️ <span class="text-warning">Star Wars</span> Saga');
      }

      // Atualiza textos da busca
      $('#searchInput').attr('placeholder', t.buscarPlaceholder);
      $('#searchBtn').text(t.botaoBuscar);

      // Renderiza filmes
      renderizarFilmes($('#searchInput').val().trim().length === 0 ? filmesOriginais : null);
    }

    // Formata data para exibição
    function formatarData(dataISO) {
      const data = new Date(dataISO);
      return data.toLocaleDateString(idiomaAtual === 'pt' ? 'pt-BR' : 'en-US');
    }

    // Renderiza os cards de filmes
    function renderizarFilmes(lista) {
      if (!lista) return;

      $('#filmesContainer').empty();

      // Centraliza se houver apenas um filme
      if (lista.length === 1) {
        $('#filmesContainer').addClass('center-single');
      } else {
        $('#filmesContainer').removeClass('center-single');
      }

      // Gera HTML dos cards
      lista.forEach(filme => {
        const t = textos[idiomaAtual];
        const poster = `assets/img/episode-${filme.episode_id}.jpg`;
        console.log("Filme:", filme);

        const card = `
          <div class="col-md-4 mb-3">
            <div class="card bg-secondary text-white h-100">
              <img src="${poster}" class="card-img-top" alt="Poster Episódio ${filme.episode_id}">
              <div class="card-body d-flex flex-column">
            <h5 class="card-title">${idiomaAtual === 'pt' ? (filme.titulo || filme.title) : filme.title}</h5>
            <p class="mb-1"><strong>${t.episodio}:</strong> ${filme.episode_id}</p>
            <p class="mb-2"><strong>${t.diretor}:</strong> ${filme.diretor || filme.director}</p>
            <a href="detalhes.php?id=${filme.episode_id}&lang=${idiomaAtual}" class="btn btn-warning">${t.detalhes}</a>
 
          </div>
        </div>
      </div>
    `;

    $('#filmesContainer').append(card);
  });
}


    function buscarFilmes() {
      const query = $('#searchInput').val().trim();

      if (query.length === 0) {
        renderizarFilmes(filmesOriginais);
        return;
      }

      $.ajax({
        url: '/projeto-starwars/public/api/filmes/buscar.php',
        method: 'GET',
        data: { nome: query },
        success: function(response) {
          try {
            const filmes = typeof response === 'string' ? JSON.parse(response) : response;

            if (!filmes || filmes.length === 0) {
              $('#filmesContainer').html(`<p class="text-muted">${textos[idiomaAtual].nenhumFilme}</p>`);
              return;
            }

            renderizarFilmes(filmes);
          } catch (e) {
            console.error("Erro ao interpretar JSON:", e);
            $('#filmesContainer').html(`<p class="text-danger">${textos[idiomaAtual].erro}</p>`);
          }
        },
        error: function(xhr, status, error) {
          console.error("Erro na requisição AJAX:", error);
          $('#filmesContainer').html(`<p class="text-danger">${textos[idiomaAtual].erro}</p>`);
        }
      });
    }

    $('#searchInput').on('input', buscarFilmes);
    $('#searchBtn').on('click', buscarFilmes);
    $('#languageSelector').on('change', function () {
      aplicarIdioma($(this).val());
    });

    function carregarFilmes(idioma) {
  $.get(`/projeto-starwars/public/api/filmes.php?lang=${idioma}`, function(response) {
    filmesOriginais.length = 0; // limpa array
    Array.prototype.push.apply(filmesOriginais, response);
    aplicarIdioma(idioma);
  }, 'json');
}


    aplicarIdioma('pt'); // idioma padrão
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3
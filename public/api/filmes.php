<?php
// Define o tipo de conteúdo como JSON
header('Content-Type: application/json');

// Função para buscar e decodificar JSON de uma URL
function getJson($url) {
    // Desativa verificação SSL (útil para evitar erros em ambientes locais)
    $opts = [
        "ssl" => [
            "verify_peer" => false,
            "verify_peer_name" => false
        ]
    ];

    // Faz a requisição e decodifica o JSON
    $json = file_get_contents($url, false, stream_context_create($opts));
    return json_decode($json, true);
}

// Busca todos os filmes da API pública SWAPI
$data = getJson("https://swapi.dev/api/films/");

// Verifica se a resposta contém resultados
if (!$data || empty($data['results'])) {
    echo json_encode(["error" => "Não foi possível obter os filmes"]);
    exit;
}

// Armazena os filmes retornados
$films = $data['results'];

// Define o idioma com base na URL ou assume 'en' como padrão
$idioma = isset($_GET['lang']) ? $_GET['lang'] : 'en';

// Títulos traduzidos para português
$titulos_pt = [
    1 => "A Ameaça Fantasma",
    2 => "Ataque dos Clones",
    3 => "A Vingança dos Sith",
    4 => "Uma Nova Esperança",
    5 => "O Império Contra-Ataca",
    6 => "O Retorno de Jedi"
];

// Verifica se foi solicitado um filme específico via parâmetro 'id'
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];
    $film = null;

    // Procura o filme com o episode_id correspondente
    foreach ($films as $f) {
        if ((int)$f['episode_id'] === $id) {
            $film = $f;
            break;
        }
    }

    // Se não encontrar o filme, retorna erro
    if (!$film) {
        echo json_encode(["error" => "Filme não encontrado"]);
        exit;
    }

    // Substitui URLs de personagens por seus nomes
    $characters = [];
    foreach ($film['characters'] as $charUrl) {
        $charData = getJson($charUrl);
        if ($charData && isset($charData['name'])) {
            $characters[] = $charData['name'];
        }
    }
    $film['characters'] = $characters;

    // Substitui URLs de planetas por seus nomes
    $planets = [];
    foreach ($film['planets'] as $planetUrl) {
        $planetData = getJson($planetUrl);
        if ($planetData && isset($planetData['name'])) {
            $planets[] = $planetData['name'];
        }
    }
    $film['planets'] = $planets;

    // Adiciona título traduzido se idioma for português
    $film['titulo'] = ($idioma === 'pt') ? ($titulos_pt[$film['episode_id']] ?? $film['title']) : $film['title'];

    // Cria alias para 'diretor' em português
    $film['diretor'] = $film['director'];

    // Retorna os dados do filme como JSON
    echo json_encode($film);
    exit;
}

// Caso não seja busca por ID, monta lista completa de filmes
$filmList = [];
foreach ($films as $film) {
    $episodeId = $film['episode_id'];

    // Aplica título traduzido se necessário
    $tituloTraduzido = ($idioma === 'pt') ? ($titulos_pt[$episodeId] ?? $film['title']) : $film['title'];

    // Monta array com dados essenciais
    $filmList[] = [
        "episode_id"   => $episodeId,
        "titulo"       => $tituloTraduzido,
        "title"        => $film['title'],
        "diretor"      => $film['director'],
        "director"     => $film['director'],
        "release_date" => $film['release_date']
    ];
}

// Ordena os filmes por data de lançamento
usort($filmList, function($a, $b) {
    return strtotime($a['release_date']) <=> strtotime($b['release_date']);
});

// Retorna a lista completa como JSON
echo json_encode($filmList);

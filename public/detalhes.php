<?php
// Define o idioma com base na URL ou assume 'pt' como padrão
$lang = $_GET['lang'] ?? 'pt';

// Captura o ID do episódio via GET
$episodeId = $_GET['id'] ?? null;

// Valida se o ID é numérico, senão exibe erro
if (!$episodeId || !is_numeric($episodeId)) {
    die($lang === 'pt' ? "ID do episódio não especificado." : "Episode ID not specified.");
}

// Monta a URL da API já com idioma e ID
$apiUrl = "http://localhost/projeto-starwars/public/api/filmes.php?id={$episodeId}&lang={$lang}";

// Faz requisição à API
$response = @file_get_contents($apiUrl);

// Verifica se houve erro na requisição
if ($response === false) {
    $err = error_get_last();
    die($lang === 'pt' ? "Erro ao acessar API: " . ($err['message'] ?? 'unknown') 
                       : "Error accessing API: " . ($err['message'] ?? 'unknown'));
}

// Decodifica o JSON retornado
$film = json_decode($response, true);

// Verifica se o filme foi encontrado
if (empty($film) || isset($film['error'])) {
    die($lang === 'pt' ? "Filme não encontrado." : "Movie not found.");
}

// Define o caminho do pôster do episódio
$poster = "assets/img/episode-{$film['episode_id']}.jpg";

// Função para calcular idade do filme em português
function calcularIdade($dataLancamento) {
    $data = new DateTime($dataLancamento);
    $hoje = new DateTime();
    $intervalo = $data->diff($hoje);
    return "{$intervalo->y} anos, {$intervalo->m} meses e {$intervalo->d} dias";
}

// Função para calcular idade do filme em inglês
function calcularIdadeEN($dataLancamento) {
    $data = new DateTime($dataLancamento);
    $hoje = new DateTime();
    $intervalo = $data->diff($hoje);
    return "{$intervalo->y} years, {$intervalo->m} months and {$intervalo->d} days";
}

// Aplica a função de idade conforme idioma
$idadeFilme = ($lang === 'pt') ? calcularIdade($film['release_date']) : calcularIdadeEN($film['release_date']);

// Garante que personagens e planetas estejam definidos
$characterNames = $film['characters'] ?? [];
$planetNames = $film['planets'] ?? [];

// Textos traduzidos para cada idioma
$textos = [
  'pt' => [
    'detalhes' => 'Detalhes',
    'episodio' => 'Episódio',
    'diretor'  => 'Diretor',
    'produtor' => 'Produtor',
    'lancamento' => 'Data de lançamento',
    'idade' => 'Idade do filme',
    'sinopse' => 'Sinopse',
    'sinopse_nao' => 'Sinopse não disponível.',
    'personagens' => 'Personagens',
    'personagens_nao' => 'Personagens não disponíveis.',
    'planetas' => '🪐 Planetas',
    'planetas_nao' => 'Planetas não disponíveis.',
    'voltar' => '⬅️ Voltar',
  ],
  'en' => [
    'detalhes' => 'Details',
    'episodio' => 'Episode',
    'diretor'  => 'Director',
    'produtor' => 'Producer',
    'lancamento' => 'Release date',
    'idade' => 'Movie age',
    'sinopse' => 'Synopsis',
    'sinopse_nao' => 'Synopsis not available.',
    'personagens' => 'Characters',
    'personagens_nao' => 'Characters not available.',
    'planetas' => '🪐 Planets',
    'planetas_nao' => 'Planets not available.',
    'voltar' => '⬅️ Back',
  ],
];

// Sinopses específicas para episódios em português
$sinopses_pt = [
  1 => "Há inquietação no Senado Galáctico. Milhares de sistemas solares declararam sua intenção de deixar a República. Esse movimento separatista, liderado pelo misterioso Conde Dookan, tornou difícil para os poucos Cavaleiros Jedi manterem a paz e a ordem na galáxia.",
  2 => "A República está em crise. Os sistemas separatistas, liderados por Conde Dookan, desafiam a autoridade do Senado. Obi-Wan investiga uma conspiração enquanto Anakin protege Padmé e enfrenta seus próprios conflitos.",
  3 => "A guerra entre os separatistas e a República se intensifica. Anakin é seduzido pelo lado sombrio, enquanto Obi-Wan tenta impedir a queda dos Jedi e o surgimento do Império.",
  4 => "A princesa Leia é capturada pelo Império. Luke Skywalker se junta à Aliança Rebelde para resgatá-la e destruir a Estrela da Morte.",
  5 => "O Império persegue os rebeldes. Luke treina com Yoda e enfrenta Darth Vader, descobrindo uma verdade chocante.",
  6 => "A Aliança Rebelde planeja destruir a nova Estrela da Morte. Luke confronta o Imperador e tenta redimir seu pai, Darth Vader."
];

// Seleciona os textos conforme idioma
$t = $textos[$lang];
?>

<!doctype html>
<html lang="<?php echo $lang === 'pt' ? 'pt-BR' : 'en'; ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo $t['detalhes']; ?> - <?php echo htmlspecialchars(($lang==='pt') ? ($film['titulo'] ?? $film['title']) : $film['title']); ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* Estilo da página de detalhes */
body { min-height:100vh; background:url('assets/img/tela-2.jpg') no-repeat center center fixed; background-size:cover; color:#fff; }
.main-content { flex:1; display:flex; flex-direction:column; justify-content:center; }
.card { background:linear-gradient(180deg,#2b3038 0%, #1f2226 100%); border:none; color:#fff; box-shadow:0 12px 30px rgba(0,0,0,.5); }
.card-img-top { width:100%; aspect-ratio:16/9; object-fit:contain; background-color:#000; padding:.5rem; }
.btn-warning { background:#f0b90b; border:none; color:#111; font-weight:600; }
.title-emoji { filter: drop-shadow(0 1px 2px rgba(0,0,0,.6)); }
</style>
</head>
<body>
<div class="container py-4 main-content">
  <!-- Título da página -->
  <h1 class="text-center mb-4 title-emoji">🎬 <small class="text-warning"><?php echo $t['detalhes']; ?></small> - <?php echo $t['episodio']; ?> <?php echo htmlspecialchars($film['episode_id']); ?></h1>

  <!-- Card com os dados do filme -->
  <div class="card mx-auto" style="max-width:720px;">
    <img src="<?php echo htmlspecialchars($poster); ?>" class="card-img-top" alt="Poster Episódio <?php echo htmlspecialchars($film['episode_id']); ?>">
    <div class="card-body">
      <h3 class="card-title"><?php echo htmlspecialchars(($lang==='pt') ? ($film['titulo'] ?? $film['title']) : $film['title']); ?></h3>
      <p><strong><?php echo $t['episodio']; ?>:</strong> <?php echo htmlspecialchars($film['episode_id']); ?></p>
      <p><strong><?php echo $t['diretor']; ?>:</strong> <?php echo htmlspecialchars($film['diretor'] ?? $film['director']); ?></p>
      <p><strong><?php echo $t['produtor']; ?>:</strong> <?php echo htmlspecialchars($film['producer']); ?></p>
      <p><strong><?php echo $t['lancamento']; ?>:</strong>
        <?php echo $lang==='pt' ? date("d/m/Y", strtotime($film['release_date'])) : date("m/d/Y", strtotime($film['release_date'])); ?>
      </p>
      <p><strong><?php echo $t['idade']; ?>:</strong> <?php echo $idadeFilme; ?></p>

      <!-- Sinopse do filme -->
      <p><strong><?php echo $t['sinopse']; ?>:</strong>
        <?php
          if ($lang === 'pt' && isset($sinopses_pt[$film['episode_id']])) {
              echo nl2br(htmlspecialchars($sinopses_pt[$film['episode_id']]));
          } elseif (!empty($film['opening_crawl'])) {
              echo nl2br(htmlspecialchars($film['opening_crawl']));
    } else {
        echo '<em>' . $t['sinopse_nao'] . '</em>';
    }
  ?>
</p>


      <?php if (!empty($characterNames)): ?>
        <p><strong><?php echo $t['personagens']; ?>:</strong></p>
        <ul>
          <?php foreach($characterNames as $name): ?>
            <li><?php echo htmlspecialchars($name); ?></li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p><em><?php echo $t['personagens_nao']; ?></em></p>
      <?php endif; ?>

      <?php if (!empty($planetNames)): ?>
        <p><strong><?php echo $t['planetas']; ?>:</strong></p>
        <ul>
          <?php foreach($planetNames as $planet): ?>
            <li><?php echo htmlspecialchars($planet); ?></li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p><em><?php echo $t['planetas_nao']; ?></em></p>
      <?php endif; ?>

      <a href="index.php?lang=<?php echo $lang; ?>" class="btn btn-warning mt-3"><?php echo $t['voltar']; ?></a>
    </div>
  </div>
</div>
</body>
</html>

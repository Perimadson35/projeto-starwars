<?php
// Define o tipo de conteúdo da resposta como JSON
header('Content-Type: application/json');

// Ativa exibição de erros para facilitar o debug (útil em ambiente de desenvolvimento)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Importa a classe de conexão com o banco de dados
require_once __DIR__ . '/../../../app/Core/Database.php';

// Instancia o objeto de banco e obtém a conexão PDO
$db = new Database();
$conn = $db->getConnection();

// Captura o parâmetro 'nome' da URL e decodifica corretamente
$nome = urldecode($_GET['nome'] ?? '');

try {
    // Prepara a consulta SQL para buscar filmes pelo título
    // COLLATE utf8_general_ci permite ignorar diferenças de maiúsculas/minúsculas e acentos
    // Ordena os resultados pelo ID do episódio (episode_id)
    $stmt = $conn->prepare("SELECT id, titulo, diretor, ano 
                            FROM filmes 
                            WHERE titulo LIKE :nome COLLATE utf8_general_ci
                            ORDER BY id ASC");

    // Executa a consulta com o parâmetro de busca
    $stmt->execute([':nome' => "%$nome%"]);

    // Obtém os resultados como array associativo
    $filmesBrutos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Se não houver resultados, retorna array vazio
    if (empty($filmesBrutos)) {
        echo json_encode([]); // resposta válida, porém sem filmes
        exit;
    }

    // Array para armazenar os filmes formatados
    $filmesFormatados = [];

    // Formata cada filme para o padrão esperado pela aplicação
    foreach ($filmesBrutos as $filme) {
        $ano = $filme['ano'];
        $dataFormatada = "$ano-01-01"; // Assume 1º de janeiro como data base

        $filmesFormatados[] = [
            'episode_id'   => $filme['id'],         // ID do episódio
            'titulo'       => $filme['titulo'],     // Título em português
            'title'        => $filme['titulo'],     // Título em inglês (mesmo valor por enquanto)
            'diretor'      => $filme['diretor'],    // Diretor em português
            'director'     => $filme['diretor'],    // Diretor em inglês (mesmo valor)
            'release_date' => $dataFormatada        // Data formatada como YYYY-01-01
        ];
    }

    // Retorna os filmes encontrados como JSON
    echo json_encode($filmesFormatados);
} catch (Exception $e) {
    // Em caso de erro, retorna status HTTP 500 e mensagem de erro
    http_response_code(500);
    echo json_encode(['erro' => 'Erro ao buscar filmes: ' . $e->getMessage()]);
}

<?php
// Importa os serviços e modelos necessários
require_once __DIR__ . '/../Services/SwapiService.php';
require_once __DIR__ . '/../Models/Logger.php';
require_once __DIR__ . '/../Models/Database.php';

// Controlador responsável por lidar com requisições relacionadas a filmes
class FilmController
{
    // Instâncias do serviço SWAPI e do logger
    private $service;
    private $logger;

    // Construtor: inicializa os objetos necessários
    public function __construct()
    {
        $this->service = new SwapiService();           // Serviço que consome dados da API SWAPI
        $this->logger = new Logger(new Database());    // Logger que registra acessos no banco
    }

    // Método principal que trata a requisição
    public function index()
    {
        // Verifica se a requisição espera uma resposta JSON (API ou AJAX)
        if (
            isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false
            || isset($_GET['json']) // Alternativamente, se o parâmetro ?json estiver presente
        ) {
            // Define o cabeçalho da resposta como JSON
            header('Content-Type: application/json; charset=utf-8');

            // Se foi solicitado um filme específico via parâmetro 'id'
            if (isset($_GET['id']) && is_numeric($_GET['id'])) {
                $id = (int) $_GET['id'];

                // Registra o acesso no log
                $this->logger->logRequest("Detalhes do filme ID {$id}");

                // Busca os dados do filme
                $film = $this->service->getFilmById($id);

                // Retorna o filme ou uma mensagem de erro
                echo $film
                    ? json_encode($film, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                    : json_encode(['error' => 'Não foi possível carregar o filme']);
            } else {
                // Registra o acesso à listagem
                $this->logger->logRequest("Listagem de filmes");

                // Busca todos os filmes
                $films = $this->service->getAllFilms();

                // Retorna os filmes ou uma mensagem de erro
                echo ($films && isset($films['results']))
                    ? json_encode($films['results'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                    : json_encode(['error' => 'Não foi possível carregar os filmes']);
            }
        } 
        // Caso seja uma requisição tradicional (HTML)
        else {
            // Se foi solicitado um filme específico
            if (isset($_GET['id']) && is_numeric($_GET['id'])) {
                $id = (int) $_GET['id'];

                // Registra o acesso no log
                $this->logger->logRequest("Acesso HTML - Detalhes do filme ID {$id}");

                // Retorna os dados do filme para uso em template
                return $this->service->getFilmById($id);
            } else {
                // Registra o acesso à listagem
                $this->logger->logRequest("Acesso HTML - Listagem de filmes");

                // Retorna todos os filmes (ou array vazio se falhar)
                return $this->service->getAllFilms()['results'] ?? [];
            }
        }
    }
}

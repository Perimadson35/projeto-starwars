<?php 

// Define a classe Router responsável por gerenciar rotas da aplicação
class Router
{
    // Array que armazenará todas as rotas registradas
    private $routes = [];

    // Método para adicionar uma nova rota
    public function add($method, $route, $callback)
    {
        // Armazena a rota com o método HTTP, caminho e função de callback
        $this->routes[] = [
            'method' => strtoupper($method), // Garante que o método esteja em maiúsculas (ex: GET, POST)
            'route' => $route,               // Caminho da rota (ex: /api/filmes)
            'callback' => $callback          // Função que será executada quando a rota for chamada
        ];
    }

    // Método para despachar a requisição para a rota correta
    public function dispatch($requestUri, $requestMethod)
    {
        // Remove a query string da URL (ex: ?id=1&lang=pt)
        $requestUri = parse_url($requestUri, PHP_URL_PATH);

        // Define o prefixo base do projeto (ajuste conforme a pasta onde está hospedado)
        $basePath = '/projeto-starwars/public';

        // Remove o prefixo base da URI, se presente
        if (strpos($requestUri, $basePath) === 0) {
            $requestUri = substr($requestUri, strlen($basePath));
        }

        // Se a URI estiver vazia ou inválida, define como raiz "/"
        if ($requestUri === '' || $requestUri === false) {
            $requestUri = '/';
        }

        // Percorre todas as rotas registradas
        foreach ($this->routes as $route) {
            // Verifica se a rota e o método HTTP coincidem com a requisição
            if ($route['route'] === $requestUri && $route['method'] === strtoupper($requestMethod)) {
                // Executa a função de callback associada à rota
                call_user_func($route['callback']);
                return;
            }
        }

        // Se nenhuma rota for encontrada, retorna erro 404
        http_response_code(404);
        echo json_encode(['error' => 'Rota não encontrada']);
    }
}

<?php

// Classe responsável por gerenciar a conexão com o banco de dados
class Database
{
    // Armazena a instância PDO
    private $pdo;

    // Armazena mensagens de erro, se houver
    private $error;

    // Construtor: inicializa a conexão com o banco ao instanciar a classe
    public function __construct()
    {
        try {
            // Caminho do arquivo de configuração
            $configPath = dirname(__DIR__, 2) . '/config/config.php';

            // Verifica se o arquivo de configuração existe
            if (!file_exists($configPath)) {
                throw new \Exception('Arquivo de configuração não encontrado.');
            }

            // Carrega as configurações
            $config = require $configPath;

            // Verifica se a chave 'db' está presente e é um array
            if (!isset($config['db']) || !is_array($config['db'])) {
                throw new \Exception('Configuração do banco de dados ausente ou inválida.');
            }

            // Extrai os dados de conexão
            $db = $config['db'];
            $host   = $db['host']   ?? 'localhost'; // Host do banco
            $dbname = $db['dbname'] ?? '';          // Nome do banco
            $user   = $db['user']   ?? '';          // Usuário
            $pass   = $db['pass']   ?? '';          // Senha

            // Verifica se o nome do banco foi informado
            if (empty($dbname)) {
                throw new \Exception('Nome do banco de dados não especificado.');
            }

            // Monta a string de conexão (DSN)
            $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";

            // Define opções para a conexão PDO
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lança exceções em erros
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Retorna resultados como array associativo
                PDO::ATTR_EMULATE_PREPARES   => false,                  // Usa prepared statements reais
            ];

            // Cria a conexão PDO
            $this->pdo = new PDO($dsn, $user, $pass, $options);
        } catch (\PDOException $e) {
            // Captura erro de PDO e armazena mensagem
            $this->error = $e->getMessage();

            // Em produção, o ideal é registrar esse erro em log
            throw new \Exception('Erro na conexão com o banco de dados: ' . $this->error);
        } catch (\Exception $e) {
            // Captura outros erros e armazena mensagem
            $this->error = $e->getMessage();
            throw new \Exception('Erro ao inicializar a conexão: ' . $this->error);
        }
    }

    // Retorna a instância PDO para uso externo
    public function getConnection()
    {
        return $this->pdo;
    }

    // Verifica se houve algum erro na conexão
    public function hasError()
    {
        return !empty($this->error);
    }

    // Retorna a mensagem de erro, se houver
    public function getError()
    {
        return $this->error;
    }
}

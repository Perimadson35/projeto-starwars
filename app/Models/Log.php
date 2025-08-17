<?php

// Importa a classe de conexão com o banco de dados
require_once __DIR__ . '/../Core/Database.php';

// Define a classe Log responsável por registrar acessos ou eventos
class Log
{
    // Método estático para registrar uma solicitação no banco
    public static function registrar($solicitacao)
    {
        // Instancia o objeto de banco de dados
        $db = new Database();

        // Obtém a conexão PDO
        $pdo = $db->getConnection();

        // Prepara a query para inserir a solicitação na tabela 'logs'
        // A data/hora é registrada automaticamente com NOW()
        $stmt = $pdo->prepare("INSERT INTO logs (data_hora, solicitacao) VALUES (NOW(), ?)");

        // Executa a query passando o conteúdo da solicitação
        $stmt->execute([$solicitacao]);
    }
}

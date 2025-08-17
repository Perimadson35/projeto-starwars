<?php

// Classe Logger responsável por registrar solicitações no banco de dados
class Logger
{
    // Armazena a conexão PDO
    private $pdo;

    // Construtor recebe uma instância da classe Database
    public function __construct($db)
    {
        // Obtém a conexão PDO a partir do objeto Database
        $this->pdo = $db->getConnection();
    }

    // Método para registrar uma solicitação no banco
    public function logRequest($solicitacao)
    {
        // SQL para inserir a data/hora e a descrição da solicitação na tabela 'logs'
        $sql = "INSERT INTO logs (data_hora, solicitacao) 
                VALUES (:data_hora, :solicitacao)";
        
        // Prepara a query para execução segura
        $stmt = $this->pdo->prepare($sql);

        // Executa a query com os valores atuais
        $stmt->execute([
            ':data_hora'   => date('Y-m-d H:i:s'), // Data e hora atual no formato padrão
            ':solicitacao' => $solicitacao         // Texto da solicitação (ex: rota acessada)
        ]);
    }
}

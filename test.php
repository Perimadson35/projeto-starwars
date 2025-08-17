<?php
date_default_timezone_set('America/Sao_Paulo');

require_once __DIR__ . '/app/Core/Database.php';
require_once __DIR__ . '/app/Core/logger/Logger.php';


$db = new Database();
$logger = new Logger($db);

// Teste de inserção
$logger->logRequest("Teste de log funcionando!");

echo "Log inserido com sucesso!";

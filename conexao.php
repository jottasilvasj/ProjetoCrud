<?php

// Copie as credenciais deste projeto para o seu ambiente local.
// Não utilize uma senha real ou compartilhada em arquivos versionados.
$servidor = getenv('DB_HOST') ?: 'localhost';
$banco = getenv('DB_NAME') ?: 'dbteste';
$usuario = getenv('DB_USER') ?: 'root';
$senha = getenv('DB_PASSWORD') ?: '267117';
$porta = getenv('DB_PORT') ?: '3306';

try {
    $cmd = new PDO(
        "mysql:host=$servidor;port=$porta;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Não foi possível conectar ao banco de dados.');
}
?>

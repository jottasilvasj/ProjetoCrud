<?php
include 'conexao.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $consulta = $cmd->prepare("SELECT * FROM tbteste ORDER BY codi_t DESC");
    $consulta->execute();

    echo json_encode(
        $consulta->fetchAll(PDO::FETCH_ASSOC),
        JSON_UNESCAPED_UNICODE
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['erro' => 'Não foi possível listar os registros.']);
}
?>

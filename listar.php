<?php
include 'conexao.php';

header('Content-Type: application/json; charset=utf-8');

$consulta = $cmd->prepare("SELECT * FROM tbteste ORDER BY codi_t DESC");
$consulta->execute();

echo json_encode($consulta->fetchAll(PDO::FETCH_ASSOC));
?>

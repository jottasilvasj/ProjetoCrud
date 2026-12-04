<?php
include 'conexao.php';

header('Content-Type: application/json; charset=utf-8');

if (isset($_POST['bt'])) {
    $vcodi = filter_input(INPUT_POST, 'txtcodi', FILTER_VALIDATE_INT);
    $vbt = $_POST['bt'];

    if ($vbt === 'Consultar') {
        $pesq = $cmd->prepare("SELECT * FROM tbteste WHERE codi_t = ?");
        $pesq->execute([$vcodi]);
        $linha = $pesq->fetch(PDO::FETCH_ASSOC);

        if ($linha) {
            echo json_encode(['status' => 'encontrado', 'registro' => $linha], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(['status' => 'nao_encontrado'], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    if ($vbt === 'Alterar') {
        $vnome = trim($_POST['txtnome'] ?? '');
        $vemail = trim($_POST['txtemail'] ?? '');
        $vsenha = trim($_POST['txtsenha'] ?? '');
        $vsexo = $_POST['txtsexo'] ?? '';
        $vdtnas = $_POST['txtdtna'] ?: null;

        try {
            $alterar = $cmd->prepare(
                "UPDATE tbteste SET nome_t = ?, email_t = ?, senha_t = ?, sexo_t = ?, dtna_t = ?
                 WHERE codi_t = ?"
            );
            $alterar->execute([$vnome, $vemail, $vsenha, $vsexo, $vdtnas, $vcodi]);

            echo "<script>
                alert('Registro alterado com sucesso!!!');
                location.href='atualizar.html';
            </script>";
        } catch (PDOException $e) {
            echo "Erro ao alterar: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        }
    }
}
?>

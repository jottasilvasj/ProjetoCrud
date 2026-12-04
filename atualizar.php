<?php
include 'conexao.php';

if (isset($_POST['bt'])) {
    $vcodi = $_POST['txtcodi'];
    $vbt   = $_POST['bt'];

    if ($vbt == 'Consultar') {
        header('Content-Type: application/json; charset=utf-8');

        $pesq = $cmd->prepare("SELECT * FROM tbteste WHERE codi_t = ?");
        $pesq->execute([$vcodi]);
        $linha = $pesq->fetch(PDO::FETCH_ASSOC);

        if ($linha) {
            echo json_encode(['status' => 'encontrado', 'registro' => $linha]);
        } else {
            echo json_encode(['status' => 'nao_encontrado']);
        }
        exit;
    }
    else if ($vbt == 'Alterar') {
        $vnome  = $_POST['txtnome'];
        $vemail = $_POST['txtemail'];
        $vsenha = $_POST['txtsenha'];
        $vsexo  = $_POST['txtsexo'];
        $vdtna  = $_POST['txtdtna'] ?: null;

        try {
            $alter = $cmd->prepare(
                "UPDATE tbteste SET nome_t = ?, email_t = ?, senha_t = ?, sexo_t = ?, dtna_t = ? WHERE codi_t = ?"
            );
            $alter->execute([$vnome, $vemail, $vsenha, $vsexo, $vdtna, $vcodi]);

            echo "<script>
                alert('Registro alterado com sucesso!!!');
                location.href='atualizar.html';
            </script>";
        } catch (PDOException $e) {
            echo "Erro ao alterar: " . $e->getMessage();
        }
    }
}
?>

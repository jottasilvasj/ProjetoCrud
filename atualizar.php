<?php
include 'conexao.php';

if (isset($_POST['bt'])) {
    $vcodi = $_POST['txtcodi'];
    $vbt = $_POST['bt'];

    if ($vbt == 'Consultar') {
        header('Content-Type: application/json');

        $pesq = $cmd->prepare("SELECT * FROM tbteste WHERE codi_t = ?");
        $pesq->execute([$vcodi]);

        if ($pesq->rowCount() > 0) {
            $linha = $pesq->fetch(PDO::FETCH_ASSOC);
            echo json_encode(['status' => 'encontrado', 'registro' => $linha]);
        } else {
            echo json_encode(['status' => 'nao_encontrado']);
        }
        exit;
    } 
    else if ($vbt == 'Alterar') {
        $vnome = $_POST['txtnome'];
        $vemai = $_POST['txtemai'];
        $vsenh = $_POST['txtsenh'];
        $vsexo = $_POST['txtsexo'];
        $vdtna = $_POST['txtdtna'];

        $alter = $cmd->prepare(
            "UPDATE tbteste SET nome_t = ?, emai_t = ?, senh_t = ?, sexo_t = ?, dtna_t = ? WHERE codi_t = ?"
        );

        $alter->execute([$vnome, $vemai, $vsenh, $vsexo, $vdtna, $vcodi]);

        echo "<script>
            alert('Registro alterado com sucesso!!!');
            location.href='alterar.html';
        </script>";
    }
}
?>
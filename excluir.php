<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id_t', FILTER_VALIDATE_INT);

    try {
        $excluir = $cmd->prepare("DELETE FROM tbteste WHERE codi_t = ?");
        $excluir->execute([$id]);

        if ($excluir->rowCount() > 0) {
            echo "<script>
                alert('Registro excluído com sucesso!');
                location.href='excluir.html';
            </script>";
        } else {
            echo "<script>
                alert('Registro não encontrado!');
                location.href='excluir.html';
            </script>";
        }

    } catch (PDOException $e) {
        echo "Erro ao excluir: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    }
}
?>

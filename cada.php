<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vnome = trim($_POST['txtnome'] ?? '');
    $vemail = trim($_POST['txtemail'] ?? '');
    $vsenha = trim($_POST['txtsenha'] ?? '');
    $vsexo = $_POST['txtsexo'] ?? '';
    $vdata = $_POST['txtdata'] ?: null;

    try {
        $cadastrar = $cmd->prepare(
            "INSERT INTO tbteste (nome_t, email_t, senha_t, sexo_t, dtna_t)
             VALUES (?, ?, ?, ?, ?)"
        );

        $cadastrar->execute([$vnome, $vemail, $vsenha, $vsexo, $vdata]);

        echo "<script>
            alert('Cadastro realizado com sucesso!');
            location.href='listar.html';
        </script>";

    } catch (PDOException $e) {
        echo "Erro ao cadastrar: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    }
}
?>

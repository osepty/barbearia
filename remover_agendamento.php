<?php
session_start();
include('config.php');

// Segurança: Só o administrador pode deletar
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Verifica se o ID foi passado via URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Deleta o agendamento pelo ID
    $sql = "DELETE FROM agendamentos WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        // Volta para o painel com uma mensagem de sucesso
        header("Location: admin.php?msg=removido");
    } else {
        echo "Erro ao remover: " . $conn->error;
    }
} else {
    header("Location: admin.php");
}
?>
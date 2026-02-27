<?php
session_start();
include('config.php');

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Lógica para adicionar novo range (caixa)
if (isset($_POST['add_bloco'])) {
    $inicio = $_POST['hora_inicio'];
    $fim = $_POST['hora_fim'];
    $conn->query("INSERT INTO disponibilidade (hora_inicio, hora_fim) VALUES ('$inicio', '$fim')");
    header("Location: admin_horarios.php");
}

// Lógica para remover a caixa
if (isset($_GET['remover'])) {
    $id = $_GET['remover'];
    $conn->query("DELETE FROM disponibilidade WHERE id = $id");
    header("Location: admin_horarios.php");
}

$blocos = $conn->query("SELECT * FROM disponibilidade ORDER BY hora_inicio ASC");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Disponibilidade - Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .grid-horarios {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .card-range {
            background: #1a1a1a;
            border: 1px solid #333;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            transition: 0.3s;
        }
        .card-range:hover { border-color: #D4AF37; }
        .card-range h3 { color: #D4AF37; font-size: 22px; margin-bottom: 10px; }
        .card-add { border: 2px dashed #444; background: transparent; }
        .btn-del { color: #ff4c4c; text-decoration: none; font-size: 13px; display: block; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2 class="dourado" style="margin-bottom: 30px;">BarberAdmin</h2>
            <a href="admin.php" style="color: #ccc; text-decoration: none; display: block; margin-bottom: 15px;">Agenda Geral</a>
            <a href="admin_horarios.php" style="color: #D4AF37; font-weight: bold; display: block; margin-bottom: 15px; text-decoration: none;">Disponibilidade</a>
            <a href="logout.php" style="color: #ff4c4c; text-decoration: none; display: block; margin-top: 50px;">Sair</a>
        </div>

        <div class="conteudo">
            <h2>Gestão de Disponibilidade</h2>
            <p style="color: #888;">Configure os intervalos de horas em que os clientes podem agendar.</p>

            <div class="grid-horarios">
                <?php while($row = $blocos->fetch_assoc()): ?>
                    <div class="card-range">
                        <h3><?php echo substr($row['hora_inicio'], 0, 5); ?> - <?php echo substr($row['hora_fim'], 0, 5); ?></h3>
                        <p style="color: #666; font-size: 12px;">Turno Ativo</p>
                        <a href="?remover=<?php echo $row['id']; ?>" class="btn-del" onclick="return confirm('Excluir este intervalo?')">Remover Caixa</a>
                    </div>
                <?php endwhile; ?>

                <div class="card-range card-add">
                    <form method="POST">
                        <p style="margin-bottom: 10px; color: #aaa;">Novo Intervalo</p>
                        <input type="time" name="hora_inicio" required style="margin-bottom: 5px;">
                        <input type="time" name="hora_fim" required style="margin-bottom: 15px;">
                        <button type="submit" name="add_bloco" class="btn-gold" style="width: 100%;">+ Adicionar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
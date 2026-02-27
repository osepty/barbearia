<?php
session_start();
include('config.php');

// 1. Proteção de acesso
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// 2. Inicializa a variável mensagem para evitar o Warning
$mensagem = "";

// 3. Lógica de Agendamento
if (isset($_POST['agendar'])) {
    $uid = $_SESSION['usuario_id'];
    $servico = $_POST['servico'];
    $data = $_POST['data'];
    $hora = $_POST['hora'];

    $sql = "INSERT INTO agendamentos (usuario_id, servico, data_agendamento, hora_agendamento) 
            VALUES ('$uid', '$servico', '$data', '$hora')";
            
    if ($conn->query($sql) === TRUE) {
        $mensagem = "Horário agendado com sucesso!";
    } else {
        $mensagem = "Erro ao agendar.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel do Cliente - BarberPremium</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2 class="dourado" style="margin-bottom: 30px;">BarberPremium</h2>
            <p style="margin-bottom: 20px; color: #fff;">Olá, <b><?php echo $_SESSION['usuario_nome']; ?></b></p>
            <a href="dashboard.php" style="color: #D4AF37;">Novo Agendamento</a>
            <a href="logout.php" style="color: #ff4c4c; margin-top: 50px;">Sair</a>
        </div>

        <div class="conteudo">
            <h2>Agendar Horário</h2>
            <p style="color: #aaa; margin-bottom: 30px;">Escolha o melhor serviço para você.</p>

            <?php 
            // Só mostra a div se a mensagem não estiver vazia
            if(!empty($mensagem)): ?>
                <div style="background:#4CAF50; color:#fff; padding:15px; border-radius:5px; margin-bottom:20px;">
                    <?php echo $mensagem; ?>
                </div>
            <?php endif; ?>

            <div class="card" style="max-width: 500px;">
                <form method="POST">
                    <label>Serviço:</label>
                    <select name="servico" required>
                        <option value="Corte Clássico">Corte Clássico</option>
                        <option value="Barba Terapia">Barba Terapia</option>
                        <option value="Corte & Barba">Corte & Barba</option>
                    </select>

                    <label>Data:</label>
                    <input type="date" name="data" required>

                    <label>Horários Disponíveis:</label>
                    <select name="hora" required>
                        <option value="">Selecione um horário...</option>
                        <?php 
                        $blocos = $conn->query("SELECT * FROM disponibilidade ORDER BY hora_inicio ASC");
                        while($bloco = $blocos->fetch_assoc()) {
                            $inicio = new DateTime($bloco['hora_inicio']);
                            $fim = new DateTime($bloco['hora_fim']);
                            while($inicio < $fim) {
                                $h = $inicio->format('H:i');
                                echo "<option value='$h'>$h</option>";
                                $inicio->modify('+30 minutes');
                            }
                        }
                        ?>
                    </select>

                    <button type="submit" name="agendar" class="btn-gold" style="width: 100%; margin-top: 20px;">Confirmar Agendamento</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
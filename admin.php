<?php
session_start();
include('config.php');

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'admin') {
    header("Location: login.php");
    exit();
}

$sql = "SELECT a.id, a.data_agendamento, a.hora_agendamento, a.servico, u.nome 
        FROM agendamentos a 
        JOIN usuarios u ON a.usuario_id = u.id 
        ORDER BY a.data_agendamento ASC, a.hora_agendamento ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel Admin - BarberPremium</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Estilo para o botão de excluir */
        .btn-delete {
            background-color: #ff4c4c;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 13px;
            font-weight: bold;
        }
        .btn-delete:hover {
            background-color: #ff0000;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
    <h2 class="dourado" style="margin-bottom: 30px;">BarberAdmin</h2>
    <p style="margin-bottom: 20px; color: #fff;">Chefia: <b><?php echo $_SESSION['usuario_nome']; ?></b></p>
    
    <a href="admin.php" style="color: #D4AF37; font-weight: bold; margin-bottom: 15px; display: block; text-decoration: none;">Agenda Geral</a>
    
    <a href="admin_horarios.php" style="color: #ccc; text-decoration: none; display: block; margin-bottom: 15px;">Disponibilidade</a>
    
    <a href="logout.php" style="color: #ff4c4c; text-decoration: none; display: block; margin-top: 50px;">Sair</a>
</div>

        <div class="conteudo">
            <h2>Gerenciar Agenda</h2>
            
            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'removido'): ?>
                <div style="background:#ff4c4c; color:#fff; padding:10px; border-radius:5px; margin-bottom:20px;">
                    Agendamento removido com sucesso!
                </div>
            <?php endif; ?>

            <div class="card">
                <table>
                    <tr>
                        <th>Data</th>
                        <th>Horário</th>
                        <th>Cliente</th>
                        <th>Serviço</th>
                        <th>Ação</th>
                    </tr>
                    <?php 
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $data_formatada = date('d/m/Y', strtotime($row['data_agendamento']));
                            echo "<tr>
                                    <td>{$data_formatada}</td>
                                    <td class='dourado'><b>{$row['hora_agendamento']}</b></td>
                                    <td>{$row['nome']}</td>
                                    <td>{$row['servico']}</td>
                                    <td>
                                        <a href='remover_agendamento.php?id={$row['id']}' 
                                           class='btn-delete' 
                                           onclick=\"return confirm('Deseja realmente excluir este agendamento?')\">
                                           Remover
                                        </a>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>Nenhum agendamento encontrado.</td></tr>";
                    }
                    ?>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
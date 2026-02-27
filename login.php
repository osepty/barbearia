<?php
session_start();
include('config.php');

$erro = "";
$sucesso = "";

// Lógica de Cadastro (AGORA COM VERIFICAÇÃO)
if (isset($_POST['cadastrar'])) {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    // 1. Verifica se o e-mail já existe no banco
    $verifica = $conn->query("SELECT id FROM usuarios WHERE email = '$email'");
    
    if ($verifica->num_rows > 0) {
        $erro = "Este e-mail já está cadastrado no sistema!";
    } else {
        // 2. Se não existe, aí sim faz o insert
        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES ('$nome', '$email', '$senha')";
        if ($conn->query($sql) === TRUE) {
            $sucesso = "Conta criada com sucesso! Faça o login abaixo.";
        } else {
            $erro = "Erro interno ao criar conta.";
        }
    }
}

// Lógica de Login (Continua igual)
if (isset($_POST['logar'])) {
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    $res = $conn->query("SELECT * FROM usuarios WHERE email = '$email'");
    if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();
        if (password_verify($senha, $user['senha'])) {
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nome'] = $user['nome'];
            $_SESSION['usuario_tipo'] = $user['tipo'];
            
            if ($user['tipo'] == 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();
        } else {
            $erro = "Senha incorreta.";
        }
    } else {
        $erro = "Usuário não encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login - BarberPremium</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="display: flex; justify-content: center; align-items: center; height: 100vh;">
    
    <div class="card" style="width: 400px;">
        <h2 class="dourado" style="text-align: center; margin-bottom: 20px;">Acesso ao Sistema</h2>
        
        <?php if($erro) echo "<p style='color:#ff4c4c; text-align:center;'>$erro</p>"; ?>
        <?php if($sucesso) echo "<p style='color:#4CAF50; text-align:center;'>$sucesso</p>"; ?>

        <form method="POST" style="border-bottom: 1px solid #333; padding-bottom: 20px; margin-bottom: 20px;">
            <input type="email" name="email" placeholder="Seu E-mail" required>
            <input type="password" name="senha" placeholder="Sua Senha" required>
            <button type="submit" name="logar" class="btn-gold" style="width: 100%;">Entrar</button>
        </form>

        <h3 style="font-size: 16px; margin-bottom: 10px; color: #aaa;">Novo por aqui? Crie uma conta:</h3>
        <form method="POST">
            <input type="text" name="nome" placeholder="Seu Nome Completo" required>
            <input type="email" name="email" placeholder="Seu E-mail" required>
            <input type="password" name="senha" placeholder="Crie uma Senha" required>
            <button type="submit" name="cadastrar" class="btn-gold" style="width: 100%; background-color: transparent; color: #D4AF37; border: 1px solid #D4AF37;">Cadastrar</button>
        </form>
    </div>

</body>
</html>
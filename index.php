<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>BarberPremium | O Estilo que Marca Presença</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Estilos exclusivos da Página Inicial */
        
        /* Cabeçalho Fixo */
        header {
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 10px rgba(0,0,0,0.5);
        }

        /* Seção Principal (Hero) com Imagem de Fundo */
        .hero {
            /* Imagem de barbearia do Unsplash com uma camada escura por cima */
            background: linear-gradient(rgba(18, 18, 18, 0.85), rgba(18, 18, 18, 0.95)), 
                        url('https://images.unsplash.com/photo-1503951914875-452162b0f3f1?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
            height: 80vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 0 20px;
        }
        .hero h1 { 
            font-size: 4rem; 
            color: #D4AF37; 
            margin-bottom: 10px; 
            text-transform: uppercase; 
            letter-spacing: 2px; 
        }
        .hero p { 
            font-size: 1.2rem; 
            color: #ccc; 
            margin-bottom: 40px; 
            max-width: 600px; 
        }

        /* Seção de Serviços */
        .servicos { 
            padding: 80px 20px; 
            text-align: center; 
            background-color: #121212; 
        }
        .servicos h2 { 
            font-size: 2.5rem; 
            color: #D4AF37; 
            margin-bottom: 50px; 
        }
        .grid-servicos { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); 
            gap: 30px; 
            max-width: 1100px; 
            margin: 0 auto; 
        }
        
        /* Cards de Serviço com Efeito */
        .card-servico { 
            background-color: #1E1E1E; 
            padding: 40px 30px; 
            border-radius: 12px; 
            border: 1px solid #333; 
            transition: all 0.3s ease; 
        }
        .card-servico:hover { 
            border-color: #D4AF37; 
            transform: translateY(-10px); /* O card "pula" pra cima */
            box-shadow: 0 10px 20px rgba(212, 175, 55, 0.1);
        }
        .card-servico h3 { font-size: 1.6rem; margin-bottom: 15px; }
        .preco { font-size: 1.8rem; font-weight: bold; margin-top: 20px; color: #fff; }

        /* Rodapé */
        footer { 
            background-color: #0a0a0a; 
            padding: 30px; 
            text-align: center; 
            border-top: 1px solid #333; 
        }
    </style>
</head>
<body>

    <header class="bg-cinza" style="padding: 20px 50px; display: flex; justify-content: space-between; align-items: center;">
        <h2 class="dourado" style="margin: 0; font-size: 24px;">BarberPremium</h2>
        <nav>
            <a href="login.php" class="btn-gold">Área do Cliente</a>
        </nav>
    </header>

    <section class="hero">
        <h1>O Corte Perfeito</h1>
        <p>Mais do que uma barbearia, um clube exclusivo. Agende seu horário online e experimente o padrão Premium de atendimento.</p>
        <a href="login.php" class="btn-gold" style="font-size: 1.2rem; padding: 15px 40px; border-radius: 30px;">Agendar Meu Horário</a>
    </section>

    <section class="servicos">
        <h2>Nossa Especialidade</h2>
        <div class="grid-servicos">
            
            <div class="card-servico">
                <h3 class="dourado">Corte Clássico</h3>
                <p style="color: #aaa; line-height: 1.6;">Tesoura ou máquina. Um corte impecável feito por mestres barbeiros, finalizado com pomada premium.</p>
                <div class="preco">R$ 45</div>
            </div>

            <div class="card-servico">
                <h3 class="dourado">Barba Terapia</h3>
                <p style="color: #aaa; line-height: 1.6;">Relaxamento total com toalha quente, massagem facial e alinhamento perfeito com navalha.</p>
                <div class="preco">R$ 35</div>
            </div>

            <div class="card-servico">
                <h3 class="dourado">Combo Premium</h3>
                <p style="color: #aaa; line-height: 1.6;">O tratamento completo para o cavalheiro moderno. Corte, barba terapia e lavagem com produtos de alta qualidade.</p>
                <div class="preco">R$ 70</div>
            </div>

        </div>
    </section>

    <footer>
        <p style="color: #666;">&copy; <?php echo date('Y'); ?> BarberPremium. Todos os direitos reservados.</p>
        <p style="color: #444; font-size: 12px; margin-top: 5px;">Aberto de Segunda a Sábado</p>
    </footer>

</body>
</html>

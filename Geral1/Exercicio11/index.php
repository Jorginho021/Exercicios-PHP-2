<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 11 - Formulário de Contato</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h1>Exercício 11 - Formulário de Contato</h1>
        
        <?php include 'dados.php'; ?>
        
        <?php if ($resultado): ?>
            <?php if ($resultado['erro']): ?>
                <div class="error">
                    ❌ <?php echo $resultado['mensagem']; ?>
                </div>
            <?php else: ?>
                <div class="result-box">
                    <div class="result-title">✅ Mensagem enviada com sucesso!</div>
                    
                    <div class="result-content">
                        <div class="result-item">
                            <strong>Nome:</strong>
                            <span><?php echo $resultado['nome']; ?></span>
                        </div>
                        
                        <div class="result-item">
                            <strong>Email:</strong>
                            <span><?php echo $resultado['email']; ?></span>
                        </div>
                        
                        <div class="result-item">
                            <strong>Assunto:</strong>
                            <span><?php echo $resultado['assunto']; ?></span>
                        </div>
                        
                        <div class="result-item">
                            <strong>Mensagem:</strong>
                            <div class="mensagem-box">
                                <?php echo nl2br($resultado['mensagem']); ?>
                            </div>
                        </div>
                        
                        <div class="confirmacao">
                            🎉 Obrigado por entrar em contato conosco! Responderemos em breve.
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <form method="POST" class="form">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" placeholder="Digite seu nome completo" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="seu@email.com" required>
            </div>
            
            <div class="form-group">
                <label for="assunto">Assunto:</label>
                <input type="text" id="assunto" name="assunto" placeholder="Qual é o assunto?" required>
            </div>
            
            <div class="form-group">
                <label for="mensagem">Mensagem:</label>
                <textarea id="mensagem" name="mensagem" placeholder="Digite sua mensagem..." rows="6" required></textarea>
            </div>
            
            <button type="submit" class="btn">Enviar Mensagem</button>
        </form>
    </div>
</body>
</html>

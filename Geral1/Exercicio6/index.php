<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 6 - Cadastro Simples</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h1>Exercício 6 - Cadastro Simples</h1>

        <?php include 'dados.php'; ?>

        <?php if ($resultado): ?>
            <?php if ($resultado['erro']): ?>
                <div class="error">❌ <?php echo $resultado['mensagem']; ?></div>
            <?php else: ?>
                <div class="success-container">
                    <div class="success-message">
                        ✓ Cadastro realizado com sucesso!
                    </div>
                    <div class="cadastro-box">
                        <div class="cadastro-item">
                            <span class="label">Nome:</span>
                            <span class="valor"><?php echo $resultado['nome']; ?></span>
                        </div>
                        <div class="cadastro-item">
                            <span class="label">Email:</span>
                            <span class="valor"><?php echo $resultado['email']; ?></span>
                        </div>
                        <div class="cadastro-item">
                            <span class="label">Idade:</span>
                            <span class="valor"><?php echo $resultado['idade']; ?></span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required placeholder="Digite seu nome completo">
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required placeholder="Digite seu email">
            </div>

            <div class="form-group">
                <label for="idade">Idade:</label>
                <input type="number" id="idade" name="idade" min="0" max="150" required placeholder="Digite sua idade">
            </div>

            <button type="submit">Cadastrar</button>
        </form>
    </div>
</body>
</html>

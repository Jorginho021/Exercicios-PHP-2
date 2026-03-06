<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 2 - Formulário com Dois Campos</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h1>Exercício 2 - Formulário com Dois Campos</h1>

        <?php include 'dados.php'; ?>

        <?php if ($resultado): ?>
            <?php if ($resultado['erro']): ?>
                <div class="error">❌ <?php echo $resultado['mensagem']; ?></div>
            <?php else: ?>
                <div class="result-box">
                    <div class="result-item"><strong>Nome:</strong> <?php echo $resultado['nome']; ?></div>
                    <div class="result-item"><strong>Idade:</strong> <?php echo $resultado['idade']; ?> anos</div>
                    
                    <?php if ($resultado['eh_maior']): ?>
                        <div class="status-maior">✓ Você é maior de idade</div>
                    <?php else: ?>
                        <div class="status-menor">✗ Você é menor de idade</div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required placeholder="Digite seu nome">
            </div>

            <div class="form-group">
                <label for="idade">Idade:</label>
                <input type="number" id="idade" name="idade" min="0" max="150" required placeholder="Digite sua idade">
            </div>

            <button type="submit">Enviar</button>
        </form>
    </div>
</body>
</html>

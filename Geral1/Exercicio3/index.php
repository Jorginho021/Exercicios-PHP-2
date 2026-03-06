<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 3 - Soma de Dois Números</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h1>Exercício 3 - Soma de Dois Números</h1>

        <?php include 'dados.php'; ?>

        <?php if ($resultado): ?>
            <?php if ($resultado['erro']): ?>
                <div class="error">❌ <?php echo $resultado['mensagem']; ?></div>
            <?php else: ?>
                <div class="result-box">
                    <div class="result-item">
                        <span class="label">Número 1:</span>
                        <span class="value"><?php echo $resultado['numero1']; ?></span>
                    </div>
                    <div class="result-item">
                        <span class="label">Número 2:</span>
                        <span class="value"><?php echo $resultado['numero2']; ?></span>
                    </div>
                    <div class="result-item total">
                        <span class="label">Resultado da soma:</span>
                        <span class="value"><?php echo $resultado['resultado']; ?></span>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="numero1">Número 1:</label>
                <input type="number" id="numero1" name="numero1" step="any" required placeholder="Digite o primeiro número">
            </div>

            <div class="form-group">
                <label for="numero2">Número 2:</label>
                <input type="number" id="numero2" name="numero2" step="any" required placeholder="Digite o segundo número">
            </div>

            <button type="submit">Somar</button>
        </form>
    </div>
</body>
</html>

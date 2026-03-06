<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 5 - Verificador de Número</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h1>Exercício 5 - Verificador de Número</h1>

        <?php include 'dados.php'; ?>

        <?php if ($resultado): ?>
            <?php if ($resultado['erro']): ?>
                <div class="error">❌ <?php echo $resultado['mensagem']; ?></div>
            <?php else: ?>
                <div class="result-box">
                    <div class="paridade-display">
                        <div class="numero-info">
                            <span class="label">Número:</span>
                            <span class="numero"><?php echo $resultado['numero']; ?></span>
                        </div>
                        <div class="resultado">
                            <?php if ($resultado['eh_par']): ?>
                                <div class="resultado-par">
                                    🔢 <strong>Par</strong>
                                </div>
                            <?php else: ?>
                                <div class="resultado-impar">
                                    🔢 <strong>Ímpar</strong>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="numero">Digite um número:</label>
                <input type="number" id="numero" name="numero" required placeholder="Ex: 42">
            </div>

            <button type="submit">Verificar</button>
        </form>
    </div>
</body>
</html>

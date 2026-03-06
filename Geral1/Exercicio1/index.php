<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 1 - Primeiro Formulário</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h1>Exercício 1 - Primeiro Formulário</h1>

        <?php include 'dados.php'; ?>

        <?php if ($resultado): ?>
            <?php if ($resultado['erro']): ?>
                <div class="error">❌ <?php echo $resultado['mensagem']; ?></div>
            <?php else: ?>
                <div class="message">✓ <?php echo $resultado['mensagem']; ?></div>
            <?php endif; ?>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required placeholder="Digite seu nome">
            </div>

            <button type="submit">Enviar</button>
        </form>
    </div>
</body>
</html>

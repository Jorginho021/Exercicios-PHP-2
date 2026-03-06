<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 8 - Seleção de Cidade</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h1>Exercício 8 - Seleção de Cidade</h1>

        <?php include 'dados.php'; ?>

        <?php if ($resultado): ?>
            <?php if ($resultado['erro']): ?>
                <div class="error">❌ <?php echo $resultado['mensagem']; ?></div>
            <?php else: ?>
                <div class="result-box">
                    <div class="result-message">
                        📍 <?php echo $resultado['nome']; ?> mora em <?php echo $resultado['cidade']; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required placeholder="Digite seu nome">
            </div>

            <div class="form-group">
                <label for="cidade">Cidade:</label>
                <select id="cidade" name="cidade" required>
                    <option value="">-- Selecione uma cidade --</option>
                    <option value="Sapucaia">Sapucaia</option>
                    <option value="Esteio">Esteio</option>
                    <option value="São Leopoldo">São Leopoldo</option>
                    <option value="Porto Alegre">Porto Alegre</option>
                </select>
            </div>

            <button type="submit">Enviar</button>
        </form>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 7 - Escolha de Sexo</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h1>Exercício 7 - Escolha de Sexo</h1>

        <?php include 'dados.php'; ?>

        <?php if ($resultado): ?>
            <?php if ($resultado['erro']): ?>
                <div class="error">❌ <?php echo $resultado['mensagem']; ?></div>
            <?php else: ?>
                <div class="success-box">
                    <div class="info-box">
                        <div class="info-row">
                            <span class="info-label">Nome:</span>
                            <span class="info-valor"><?php echo $resultado['nome']; ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Sexo:</span>
                            <span class="info-valor"><?php 
                                $sexo = $resultado['sexo'];
                                $emoji = '';
                                if ($sexo === 'Masculino') {
                                    $emoji = '♂️';
                                } elseif ($sexo === 'Feminino') {
                                    $emoji = '♀️';
                                } else {
                                    $emoji = '⚪';
                                }
                                echo $emoji . ' ' . $sexo;
                            ?></span>
                        </div>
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
                <label>Sexo:</label>
                <div class="radio-group">
                    <div class="radio-option">
                        <input type="radio" id="masculino" name="sexo" value="masculino" required>
                        <label for="masculino">Masculino</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" id="feminino" name="sexo" value="feminino" required>
                        <label for="feminino">Feminino</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" id="outro" name="sexo" value="outro" required>
                        <label for="outro">Outro</label>
                    </div>
                </div>
            </div>

            <button type="submit">Enviar</button>
        </form>
    </div>
</body>
</html>

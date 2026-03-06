<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 9 - Checkbox de Interesses</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h1>Exercício 9 - Seleção de Linguagens</h1>

        <?php include 'dados.php'; ?>

        <?php if ($resultado): ?>
            <?php if ($resultado['erro']): ?>
                <div class="error">❌ <?php echo $resultado['mensagem']; ?></div>
            <?php else: ?>
                <div class="result-box">
                    <div class="result-title">📚 Linguagens escolhidas:</div>
                    <div class="linguagens-list">
                        <?php foreach ($resultado['linguagens'] as $linguagem): ?>
                            <div class="linguagem-badge">
                                <?php 
                                    $emojis = [
                                        'Html' => '🌐',
                                        'Css' => '🎨',
                                        'Javascript' => '⚡',
                                        'Php' => '🐘',
                                        'Java' => '☕'
                                    ];
                                    $emoji = $emojis[$linguagem] ?? '💻';
                                    echo $emoji . ' ' . $linguagem;
                                ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label class="label-title">Escolha as linguagens que conhece:</label>
                <div class="checkbox-group">
                    <div class="checkbox-option">
                        <input type="checkbox" id="html" name="linguagens[]" value="html">
                        <label for="html">HTML</label>
                    </div>
                    <div class="checkbox-option">
                        <input type="checkbox" id="css" name="linguagens[]" value="css">
                        <label for="css">CSS</label>
                    </div>
                    <div class="checkbox-option">
                        <input type="checkbox" id="javascript" name="linguagens[]" value="javascript">
                        <label for="javascript">JavaScript</label>
                    </div>
                    <div class="checkbox-option">
                        <input type="checkbox" id="php" name="linguagens[]" value="php">
                        <label for="php">PHP</label>
                    </div>
                    <div class="checkbox-option">
                        <input type="checkbox" id="java" name="linguagens[]" value="java">
                        <label for="java">Java</label>
                    </div>
                </div>
            </div>

            <button type="submit">Enviar</button>
        </form>
    </div>
</body>
</html>

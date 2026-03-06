<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 4 - Calculadora Simples</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h1>Exercício 4 - Calculadora Simples</h1>

        <?php include 'dados.php'; ?>

        <?php if ($resultado): ?>
            <?php if ($resultado['erro']): ?>
                <div class="error">❌ <?php echo $resultado['mensagem']; ?></div>
            <?php else: ?>
                <div class="result-box">
                    <div class="calc-display">
                        <div class="calc-line">
                            <span class="number"><?php echo $resultado['numero1']; ?></span>
                            <span class="operator"><?php 
                                switch($resultado['operacao']) {
                                    case 'Soma': echo '+'; break;
                                    case 'Subtração': echo '−'; break;
                                    case 'Multiplicação': echo '×'; break;
                                    case 'Divisão': echo '÷'; break;
                                }
                            ?></span>
                            <span class="number"><?php echo $resultado['numero2']; ?></span>
                        </div>
                        <div class="calc-result">
                            <span class="label">Resultado:</span>
                            <span class="value"><?php echo $resultado['resultado']; ?></span>
                        </div>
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
                <label for="operacao">Operação:</label>
                <select id="operacao" name="operacao" required>
                    <option value="">-- Selecione uma operação --</option>
                    <option value="somar">Somar</option>
                    <option value="subtrair">Subtrair</option>
                    <option value="multiplicar">Multiplicar</option>
                    <option value="dividir">Dividir</option>
                </select>
            </div>

            <div class="form-group">
                <label for="numero2">Número 2:</label>
                <input type="number" id="numero2" name="numero2" step="any" required placeholder="Digite o segundo número">
            </div>

            <button type="submit">Calcular</button>
        </form>
    </div>
</body>
</html>

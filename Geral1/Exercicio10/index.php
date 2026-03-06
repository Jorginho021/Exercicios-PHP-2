<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 10 - Formulário Completo</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h1>Exercício 10 - Formulário Completo</h1>
        
        <?php include 'dados.php'; ?>
        
        <?php if ($resultado): ?>
            <?php if ($resultado['erro']): ?>
                <div class="error">
                    ❌ <?php echo $resultado['mensagem']; ?>
                </div>
            <?php else: ?>
                <div class="result-box">
                    <div class="result-title">✅ Cadastro realizado com sucesso!</div>
                    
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
                            <strong>Idade:</strong>
                            <span><?php echo $resultado['idade']; ?></span>
                        </div>
                        
                        <div class="result-item">
                            <strong>Sexo:</strong>
                            <span><?php echo $resultado['sexo']; ?></span>
                        </div>
                        
                        <div class="result-item">
                            <strong>Cidade:</strong>
                            <span><?php echo $resultado['cidade']; ?></span>
                        </div>
                        
                        <div class="result-item">
                            <strong>Linguagens favoritas:</strong>
                            <div class="linguagens-list">
                                <?php foreach ($resultado['linguagens'] as $linguagem): ?>
                                    <span class="linguagem-badge"><?php echo $linguagem; ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <form method="POST" class="form">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" placeholder="Digite seu nome" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="seu@email.com" required>
            </div>
            
            <div class="form-group">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" placeholder="Mínimo 6 caracteres" required>
            </div>
            
            <div class="form-group">
                <label for="idade">Idade:</label>
                <input type="number" id="idade" name="idade" placeholder="ex: 25" min="0" max="150" required>
            </div>
            
            <div class="form-group">
                <label>Sexo:</label>
                <div class="radio-group">
                    <div class="radio-option">
                        <input type="radio" id="masculino" name="sexo" value="Masculino">
                        <label for="masculino">♂️ Masculino</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" id="feminino" name="sexo" value="Feminino">
                        <label for="feminino">♀️ Feminino</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" id="outro" name="sexo" value="Outro">
                        <label for="outro">⚪ Outro</label>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="cidade">Cidade:</label>
                <select id="cidade" name="cidade" required>
                    <option value="">Selecione uma cidade...</option>
                    <option value="Sapucaia">Sapucaia</option>
                    <option value="Esteio">Esteio</option>
                    <option value="São Leopoldo">São Leopoldo</option>
                    <option value="Porto Alegre">Porto Alegre</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Linguagens favoritas:</label>
                <div class="checkbox-group">
                    <div class="checkbox-option">
                        <input type="checkbox" id="html" name="linguagens[]" value="html">
                        <label for="html">🌐 HTML</label>
                    </div>
                    <div class="checkbox-option">
                        <input type="checkbox" id="css" name="linguagens[]" value="css">
                        <label for="css">🎨 CSS</label>
                    </div>
                    <div class="checkbox-option">
                        <input type="checkbox" id="javascript" name="linguagens[]" value="javascript">
                        <label for="javascript">⚡ JavaScript</label>
                    </div>
                    <div class="checkbox-option">
                        <input type="checkbox" id="php" name="linguagens[]" value="php">
                        <label for="php">🐘 PHP</label>
                    </div>
                    <div class="checkbox-option">
                        <input type="checkbox" id="java" name="linguagens[]" value="java">
                        <label for="java">☕ Java</label>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn">Enviar Cadastro</button>
        </form>
    </div>
</body>
</html>

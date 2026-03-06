<?php
// Arquivo para processar dados do formulário - Exercício 2

function processar_dados($nome, $idade) {
    // Limpa os dados
    $nome = trim($nome);
    $idade = trim($idade);
    
    // Validação
    if (empty($nome) || empty($idade)) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, preencha todos os campos!'
        ];
    }
    
    // Valida se idade é um número válido
    if (!is_numeric($idade) || $idade < 0 || $idade > 150) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, digite uma idade válida (0-150)!'
        ];
    }
    
    // Converte para inteiro
    $idade = (int)$idade;
    
    // Remove caracteres perigosos
    $nome = htmlspecialchars($nome);
    
    // Verifica maioridade
    $eh_maior = $idade >= 18;
    
    return [
        'erro' => false,
        'nome' => $nome,
        'idade' => $idade,
        'eh_maior' => $eh_maior
    ];
}

// Processa o formulário se foi enviado
$resultado = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'] ?? '';
    $idade = $_POST['idade'] ?? '';
    $resultado = processar_dados($nome, $idade);
}
?>

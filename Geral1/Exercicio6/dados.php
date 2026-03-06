<?php
// Arquivo para processar dados do formulário - Exercício 6

function processar_cadastro($nome, $email, $idade) {
    // Limpa os dados
    $nome = trim($nome);
    $email = trim($email);
    $idade = trim($idade);
    
    // Validação
    if (empty($nome) || empty($email) || empty($idade)) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, preencha todos os campos!'
        ];
    }
    
    // Valida email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, digite um email válido!'
        ];
    }
    
    // Valida idade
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
    $email = htmlspecialchars($email);
    
    return [
        'erro' => false,
        'nome' => $nome,
        'email' => $email,
        'idade' => $idade
    ];
}

// Processa o formulário se foi enviado
$resultado = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $idade = $_POST['idade'] ?? '';
    $resultado = processar_cadastro($nome, $email, $idade);
}
?>

<?php
// Arquivo para processar dados do formulário

function processar_nome($nome) {
    // Limpa e valida o nome
    $nome = trim($nome);
    
    if (empty($nome)) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, digite seu nome.'
        ];
    }
    
    // Remove caracteres perigosos
    $nome = htmlspecialchars($nome);
    
    return [
        'erro' => false,
        'mensagem' => 'Olá, ' . $nome . '!'
    ];
}

// Processa o formulário se foi enviado
$resultado = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'] ?? '';
    $resultado = processar_nome($nome);
}
?>

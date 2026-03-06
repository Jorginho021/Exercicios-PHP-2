<?php
// Arquivo para processar dados do formulário - Exercício 11

function processar_contato($dados) {
    // Validação de campos vazios usando isset()
    if (!isset($dados['nome']) || empty(trim($dados['nome']))) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, digite seu nome!'
        ];
    }
    
    if (!isset($dados['email']) || empty(trim($dados['email']))) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, digite seu email!'
        ];
    }
    
    if (!isset($dados['assunto']) || empty(trim($dados['assunto']))) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, digite um assunto!'
        ];
    }
    
    if (!isset($dados['mensagem']) || empty(trim($dados['mensagem']))) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, digite sua mensagem!'
        ];
    }
    
    // Validação de email
    if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, digite um email válido!'
        ];
    }
    
    // Limpa e sanitiza os dados usando htmlspecialchars()
    $nome = htmlspecialchars(trim($dados['nome']));
    $email = htmlspecialchars(trim($dados['email']));
    $assunto = htmlspecialchars(trim($dados['assunto']));
    $mensagem = htmlspecialchars(trim($dados['mensagem']));
    
    return [
        'erro' => false,
        'nome' => $nome,
        'email' => $email,
        'assunto' => $assunto,
        'mensagem' => $mensagem
    ];
}

// Processa o formulário se foi enviado
$resultado = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $resultado = processar_contato($_POST);
}
?>

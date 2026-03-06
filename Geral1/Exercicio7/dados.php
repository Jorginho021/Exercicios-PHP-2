<?php
// Arquivo para processar dados do formulário - Exercício 7

function processar_sexo($nome, $sexo) {
    // Limpa os dados
    $nome = trim($nome);
    $sexo = trim($sexo);
    
    // Validação
    if (empty($nome)) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, digite seu nome!'
        ];
    }
    
    if (empty($sexo)) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, selecione uma opção de sexo!'
        ];
    }
    
    // Valida se sexo é um valor permitido
    $sexos_permitidos = ['masculino', 'feminino', 'outro'];
    if (!in_array($sexo, $sexos_permitidos)) {
        return [
            'erro' => true,
            'mensagem' => 'Opção de sexo inválida!'
        ];
    }
    
    // Remove caracteres perigosos
    $nome = htmlspecialchars($nome);
    
    // Formata o sexo para exibição
    $sexo_formatado = ucfirst($sexo);
    
    return [
        'erro' => false,
        'nome' => $nome,
        'sexo' => $sexo_formatado
    ];
}

// Processa o formulário se foi enviado
$resultado = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'] ?? '';
    $sexo = $_POST['sexo'] ?? '';
    $resultado = processar_sexo($nome, $sexo);
}
?>

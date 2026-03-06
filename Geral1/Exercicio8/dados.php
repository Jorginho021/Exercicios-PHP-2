<?php
// Arquivo para processar dados do formulário - Exercício 8

function processar_cidade($nome, $cidade) {
    // Limpa os dados
    $nome = trim($nome);
    $cidade = trim($cidade);
    
    // Validação
    if (empty($nome)) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, digite seu nome!'
        ];
    }
    
    if (empty($cidade)) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, selecione uma cidade!'
        ];
    }
    
    // Cidades permitidas
    $cidades_permitidas = ['sapucaia', 'esteio', 'são leopoldo', 'porto alegre'];
    if (!in_array(strtolower($cidade), $cidades_permitidas)) {
        return [
            'erro' => true,
            'mensagem' => 'Cidade inválida!'
        ];
    }
    
    // Remove caracteres perigosos
    $nome = htmlspecialchars($nome);
    $cidade = htmlspecialchars($cidade);
    
    return [
        'erro' => false,
        'nome' => $nome,
        'cidade' => $cidade
    ];
}

// Processa o formulário se foi enviado
$resultado = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'] ?? '';
    $cidade = $_POST['cidade'] ?? '';
    $resultado = processar_cidade($nome, $cidade);
}
?>

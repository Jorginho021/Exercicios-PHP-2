<?php
// Arquivo para processar dados do formulário - Exercício 3

function somar_numeros($numero1, $numero2) {
    // Limpa os dados
    $numero1 = trim($numero1);
    $numero2 = trim($numero2);
    
    // Validação
    if (empty($numero1) || empty($numero2)) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, preencha todos os campos!'
        ];
    }
    
    // Valida se são números válidos
    if (!is_numeric($numero1) || !is_numeric($numero2)) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, digite apenas números!'
        ];
    }
    
    // Converte para float para aceitar números decimais
    $numero1 = (float)$numero1;
    $numero2 = (float)$numero2;
    
    // Realiza a soma
    $resultado = $numero1 + $numero2;
    
    return [
        'erro' => false,
        'numero1' => $numero1,
        'numero2' => $numero2,
        'resultado' => $resultado
    ];
}

// Processa o formulário se foi enviado
$resultado = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $numero1 = $_POST['numero1'] ?? '';
    $numero2 = $_POST['numero2'] ?? '';
    $resultado = somar_numeros($numero1, $numero2);
}
?>

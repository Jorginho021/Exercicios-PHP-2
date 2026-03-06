<?php
// Arquivo para processar dados do formulário - Exercício 5

function verificar_paridade($numero) {
    // Limpa o dado
    $numero = trim($numero);
    
    // Validação
    if (empty($numero)) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, digite um número!'
        ];
    }
    
    // Valida se é um número válido
    if (!is_numeric($numero)) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, digite um número válido!'
        ];
    }
    
    // Converte para inteiro
    $numero = (int)$numero;
    
    // Verifica se é par ou ímpar usando o operador %
    $eh_par = ($numero % 2) == 0;
    $paridade = $eh_par ? 'Par' : 'Ímpar';
    
    return [
        'erro' => false,
        'numero' => $numero,
        'paridade' => $paridade,
        'eh_par' => $eh_par
    ];
}

// Processa o formulário se foi enviado
$resultado = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $numero = $_POST['numero'] ?? '';
    $resultado = verificar_paridade($numero);
}
?>

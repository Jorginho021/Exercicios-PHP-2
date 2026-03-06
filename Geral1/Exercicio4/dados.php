<?php
// Arquivo para processar dados do formulário - Exercício 4

function calcular($numero1, $numero2, $operacao) {
    // Limpa os dados
    $numero1 = trim($numero1);
    $numero2 = trim($numero2);
    $operacao = trim($operacao);
    
    // Validação
    if (empty($numero1) || empty($numero2) || empty($operacao)) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, preencha todos os campos!'
        ];
    }
    
    // Valida se são números válidos
    if (!is_numeric($numero1) || !is_numeric($numero2)) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, digite apenas números válidos!'
        ];
    }
    
    // Converte para float
    $numero1 = (float)$numero1;
    $numero2 = (float)$numero2;
    
    // Realiza o cálculo baseado na operação
    $resultado = 0;
    $operacao_nome = '';
    
    switch($operacao) {
        case 'somar':
            $resultado = $numero1 + $numero2;
            $operacao_nome = 'Soma';
            break;
        case 'subtrair':
            $resultado = $numero1 - $numero2;
            $operacao_nome = 'Subtração';
            break;
        case 'multiplicar':
            $resultado = $numero1 * $numero2;
            $operacao_nome = 'Multiplicação';
            break;
        case 'dividir':
            // Valida divisão por zero
            if ($numero2 == 0) {
                return [
                    'erro' => true,
                    'mensagem' => 'Não é possível dividir por zero!'
                ];
            }
            $resultado = $numero1 / $numero2;
            $operacao_nome = 'Divisão';
            break;
        default:
            return [
                'erro' => true,
                'mensagem' => 'Operação inválida!'
            ];
    }
    
    return [
        'erro' => false,
        'numero1' => $numero1,
        'numero2' => $numero2,
        'operacao' => $operacao_nome,
        'resultado' => $resultado
    ];
}

// Processa o formulário se foi enviado
$resultado = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $numero1 = $_POST['numero1'] ?? '';
    $numero2 = $_POST['numero2'] ?? '';
    $operacao = $_POST['operacao'] ?? '';
    $resultado = calcular($numero1, $numero2, $operacao);
}
?>

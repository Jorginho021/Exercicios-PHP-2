<?php
// Arquivo para processar dados do formulário - Exercício 9

function processar_linguagens($linguagens) {
    // Validação
    if (empty($linguagens) || !is_array($linguagens)) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, selecione pelo menos uma linguagem!'
        ];
    }
    
    // Linguagens permitidas
    $linguagens_permitidas = ['html', 'css', 'javascript', 'php', 'java'];
    
    // Filtra e limpa as linguagens selecionadas
    $linguagens_selecionadas = [];
    foreach ($linguagens as $linguagem) {
        $linguagem = trim($linguagem);
        if (!empty($linguagem) && in_array(strtolower($linguagem), $linguagens_permitidas)) {
            // Capitaliza a primeira letra
            $linguagens_selecionadas[] = ucfirst(strtolower($linguagem));
        }
    }
    
    // Verifica se há linguagens válidas após filtro
    if (empty($linguagens_selecionadas)) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, selecione linguagens válidas!'
        ];
    }
    
    // Remove duplicatas mantendo a ordem
    $linguagens_selecionadas = array_unique($linguagens_selecionadas);
    
    return [
        'erro' => false,
        'linguagens' => $linguagens_selecionadas
    ];
}

// Processa o formulário se foi enviado
$resultado = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $linguagens = $_POST['linguagens'] ?? [];
    $resultado = processar_linguagens($linguagens);
}
?>

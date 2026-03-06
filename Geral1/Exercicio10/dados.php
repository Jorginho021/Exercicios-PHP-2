<?php
// Arquivo para processar dados do formulário - Exercício 10

function processar_cadastro($dados) {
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
    
    if (!isset($dados['senha']) || empty(trim($dados['senha']))) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, digite uma senha!'
        ];
    }
    
    if (!isset($dados['idade']) || empty(trim($dados['idade']))) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, digite sua idade!'
        ];
    }
    
    if (!isset($dados['sexo']) || empty(trim($dados['sexo']))) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, selecione um sexo!'
        ];
    }
    
    if (!isset($dados['cidade']) || empty(trim($dados['cidade']))) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, selecione uma cidade!'
        ];
    }
    
    if (!isset($dados['linguagens']) || empty($dados['linguagens'])) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, selecione pelo menos uma linguagem!'
        ];
    }
    
    // Validação de email
    if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, digite um email válido!'
        ];
    }
    
    // Validação de idade
    if (!is_numeric($dados['idade']) || $dados['idade'] < 0 || $dados['idade'] > 150) {
        return [
            'erro' => true,
            'mensagem' => 'Por favor, digite uma idade válida (0-150)!'
        ];
    }
    
    // Validação de senha (mínimo 6 caracteres)
    if (strlen($dados['senha']) < 6) {
        return [
            'erro' => true,
            'mensagem' => 'A senha deve ter no mínimo 6 caracteres!'
        ];
    }
    
    // Limpa e sanitiza os dados usando htmlspecialchars()
    $nome = htmlspecialchars(trim($dados['nome']));
    $email = htmlspecialchars(trim($dados['email']));
    $senha = htmlspecialchars(trim($dados['senha']));
    $idade = (int)$dados['idade'];
    $sexo = htmlspecialchars(trim($dados['sexo']));
    $cidade = htmlspecialchars(trim($dados['cidade']));
    
    // Linguagens permitidas
    $linguagens_permitidas = ['html', 'css', 'javascript', 'php', 'java'];
    $linguagens_selecionadas = [];
    
    // Filtra e limpa as linguagens selecionadas
    foreach ($dados['linguagens'] as $linguagem) {
        $linguagem = trim($linguagem);
        if (!empty($linguagem) && in_array(strtolower($linguagem), $linguagens_permitidas)) {
            $linguagens_selecionadas[] = htmlspecialchars(ucfirst(strtolower($linguagem)));
        }
    }
    
    // Remove duplicatas
    $linguagens_selecionadas = array_unique($linguagens_selecionadas);
    
    return [
        'erro' => false,
        'nome' => $nome,
        'email' => $email,
        'senha' => $senha,
        'idade' => $idade,
        'sexo' => $sexo,
        'cidade' => $cidade,
        'linguagens' => $linguagens_selecionadas
    ];
}

// Processa o formulário se foi enviado
$resultado = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $resultado = processar_cadastro($_POST);
}
?>

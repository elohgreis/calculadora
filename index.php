<?php
// 1. Inicializa o visor
$resultado = '';

// 2. Verifica se o formulário foi enviado (o botão '=' foi pressionado)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['igual'])) {
    // 3. Captura a expressão completa do campo 'visor'
    $expressao = $_POST['visor'];

    // 4. Lógica de Cálculo (AVISO: A função 'eval()' é poderosa, mas perigosa em produção sem validação rigorosa.
    // Para um projeto real, você usaria uma função de parsing mais segura).
    try {
        // Remove caracteres que não são números, operadores básicos ou ponto decimal
        $expressao_limpa = preg_replace('/[^0-9+\-*\/.]/', '', $expressao);
        
        // Se a expressão não estiver vazia, tenta calcular
        if (!empty($expressao_limpa)) {
            // Executa a expressão matemática
            // Usamos '@' para suprimir erros do eval (como divisão por zero)
            @eval('$resultado = ' . $expressao_limpa . ';');
        } else {
            $resultado = 'Erro: Expressão vazia';
        }

    } catch (Exception $e) {
        $resultado = 'Erro de Cálculo';
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['limpar'])) {
    // 5. Limpa o resultado quando o botão 'C' é pressionado
    $resultado = '';
} else if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['valor'])) {
    // 6. Concatena o valor do botão clicado ao visor
    $resultado = $_POST['visor'] . $_POST['valor'];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora PHP Simples</title>
    <style>
        <?php include 'style.css'; // Link para o arquivo CSS externo ?>
    </style>
</head>
<body>

    <div class="calculadora">
        <form method="post" action="">
            
            <input type="text" class="visor" name="visor" value="<?php echo htmlspecialchars($resultado); ?>" readonly>

            <div class="botoes">
                
                <button type="submit" name="limpar" value="limpar" class="botao limpar">C</button>
                <button type="submit" name="valor" value="/" class="botao operador">/</button>
                <button type="submit" name="valor" value="*" class="botao operador">x</button>
                
                <button type="submit" name="valor" value="7" class="botao numero">7</button>
                <button type="submit" name="valor" value="8" class="botao numero">8</button>
                <button type="submit" name="valor" value="9" class="botao numero">9</button>
                <button type="submit" name="valor" value="-" class="botao operador">-</button>
                
                <button type="submit" name="valor" value="4" class="botao numero">4</button>
                <button type="submit" name="valor" value="5" class="botao numero">5</button>
                <button type="submit" name="valor" value="6" class="botao numero">6</button>
                <button type="submit" name="valor" value="+" class="botao operador">+</button>
                
                <button type="submit" name="valor" value="1" class="botao numero">1</button>
                <button type="submit" name="valor" value="2" class="botao numero">2</button>
                <button type="submit" name="valor" value="3" class="botao numero">3</button>
                
                <button type="submit" name="igual" value="igual" class="botao igual">=</button>
                
                <button type="submit" name="valor" value="0" class="botao zero">0</button>
                <button type="submit" name="valor" value="." class="botao ponto">.</button>
            </div>
        </form>
    </div>
</body>
</html>
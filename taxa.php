<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 3 - Taxa DETRAN</title>
</head>
<body>
    <h2>Cálculo de Taxa de Transferência - DETRAN</h2>
    
    <form action="" method="POST">
        <p>
            <label for="ano">Ano de Fabricação:</label><br>
            <input type="number" name="ano" min="1900" max="2027" required>
        </p>
        <p>
            <label for="valor">Valor de Tabela (R$):</label><br>
            <input type="number" name="valor" step="0.01" min="0" required>
        </p>
        <button type="submit" name="calcular">Calcular Taxa</button>
    </form>

    <?php
    if (isset($_POST['calcular'])) {
        $ano = intval($_POST['ano']);
        $valor = floatval($_POST['valor']);

        // Define a alíquota com base no ano
        if ($ano < 2015) {
            $porcentagem = 0.01; // 1%
        } else {
            $porcentagem = 0.015; // 1.5%
        }

        $taxaPaga = $valor * $porcentagem;

        // Formatação dos valores para o padrão de moeda brasileiro
        $valorFormatado = number_format($valor, 2, ',', '.');
        $taxaFormatada = number_format($taxaPaga, 2, ',', '.');
        $aliquotaTexto = $porcentagem * 100;

        echo "<h3>Resultado do Cálculo:</h3>";
        echo "<p>Ano do veículo: $ano</p>";
        echo "<p>Valor de tabela: R$ $valorFormatado</p>";
        echo "<p>Alíquota aplicada: $aliquotaTexto%</p>";
        echo "<p><strong>Taxa DETRAN a ser paga: R$ $taxaFormatada</strong></p>";
    }
    ?>
</body>
</html>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 1 - Verificador de Número</title>
</head>
<body>
    <h2>Verificar Número (Positivo, Negativo ou Zero)</h2>
    
    <form action="" method="POST">
        <label for="numero">Digite um número:</label>
        <input type="number" name="numero" step="any" required>
        <button type="submit" name="verificar">Verificar</button>
    </form>

    <?php
    if (isset($_POST['verificar'])) {
        $num = $_POST['numero'];

        echo "<h3>Resultado:</h3>";
        if ($num > 0) {
            echo "<p>O número <strong>$num</strong> é POSITIVO.</p>";
        } elseif ($num < 0) {
            echo "<p>O número <strong>$num</strong> é NEGATIVO.</p>";
        } else {
            echo "<p>O número é <strong>ZERO</strong>.</p>";
        }
    }
    ?>
</body>
</html>
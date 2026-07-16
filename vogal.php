<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 2 - Verificar Vogais</title>
</head>
<body>
    <h2>Verificar se a letra é uma vogal</h2>
    
    <form action="" method="POST">
        <label for="letra">Digite uma letra:</label>
        <input type="text" name="letra" maxlength="1" required>
        <button type="submit" name="verificar">Verificar</button>
    </form>

    <?php
    if (isset($_POST['verificar'])) {
        // Pega a letra, remove espaços e converte para minúscula
        $letra = strtolower(trim($_POST['letra']));

        // Array com todas as vogais
        $vogais = ['a', 'e', 'i', 'o', 'u'];

        echo "<h3>Resultado:</h3>";
        
        if ($letra === "") {
            echo "<p>Por favor, digite uma letra válida.</p>";
        } elseif (in_array($letra, $vogais)) {
            echo "<p>A letra digitada ('<strong>" . strtoupper($letra) . "</strong>') <strong>É uma vogal</strong>.</p>";
        } else {
            echo "<p>A letra digitada ('<strong>" . strtoupper($letra) . "</strong>') <strong>NÃO é uma vogal</strong> (é uma consoante ou caractere especial).</p>";
        }
    }
    ?>
</body>
</html>
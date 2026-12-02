<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Classificação de Triângulos</title>
</head>
<body>
    <h1>Classificação de Triângulos</h1>
    <form method="POST">
        <label>Primeiro lado:</label>
        <input type="number" name="lado1" required><br>

        <label>Segundo lado:</label>
        <input type="number" name="lado2" required><br>

        <label>Terceiro lado:</label>
        <input type="number" name="lado3" required><br>
        <button type="submit">Classificar</button>
    </form>

    <?php
    if (isset($_POST["lado1"]) && isset($_POST["lado2"]) && isset($_POST["lado3"])) {
        $a = $_POST["lado1"];
        $b = $_POST["lado2"];
        $c = $_POST["lado3"];

        if ($a <= 0 || $b <= 0 || $c <= 0) {
            echo "<p>Os lados devem ser maiores que zero.</p>";
        }
        elseif ($a + $b > $c && $a + $c > $b && $b + $c > $a) {

            if ($a == $b && $b == $c) {
                echo "<p>O triângulo é Equilátero.</p>";
            }
            elseif ($a == $b || $a == $c || $b == $c) {
                echo "<p>O triângulo é Isósceles.</p>";
            }
            else {
                echo "<p>O triângulo é Escaleno.</p>";
            }
        }
        else {
            echo "<p>Os valores informados não formam um triângulo.</p>";
        }
    }
    ?>
</body>
</html>
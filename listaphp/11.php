<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Intervalo de Números</title>

    <style>
        .numero {
            color: blue;
            font-weight: bold;
            margin: 5px;
        }
    </style>
</head>
<body>
    <h1>Intervalo de Números</h1>
    <form method="POST">
        <label>Primeiro número:</label>
        <input type="number" name="inicio" required><br>

        <label>Segundo número:</label>
        <input type="number" name="fim" required><br>
        <button type="submit">Mostrar intervalo</button>
    </form>

    <?php
    if (isset($_POST["inicio"]) && isset($_POST["fim"])) {
        $inicio = $_POST["inicio"];
        $fim = $_POST["fim"];
        if ($inicio > $fim) {
            $temp = $inicio;
            $inicio = $fim;
            $fim = $temp;
        }
        echo "<h2>Números do intervalo:</h2>";
        for ($i = $inicio; $i <= $fim; $i++) {
            echo "<span class='numero'>$i</span>";
        }
    }
    ?>
</body>
</html>
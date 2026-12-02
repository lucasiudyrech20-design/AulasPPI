<?php
$numeros = [10, 25, 5, 40, 15];

$soma = 0;
$maior = $numeros[0];
$menor = $numeros[0];

foreach ($numeros as $numero) {
    $soma += $numero;
    if ($numero > $maior) {
        $maior = $numero;
    }
    if ($numero < $menor) {
        $menor = $numero;
    }
}
echo "Soma: " . $soma . "<br>";
echo "Maior número: " . $maior . "<br>";
echo "Menor número: " . $menor;
?>

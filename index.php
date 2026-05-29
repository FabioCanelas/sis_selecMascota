<?php
require 'entrenar.php';

$p = new Perceptron();

if ($_POST) {
    $x1 = $_POST['horaSueño'];
    $x2 = $_POST['alimentacion'];
    $x3 = $_POST['motivacion'];

    $resultado = $p->predecir($x1, $x2, $x3);

    if ($resultado >= 0.8) {
        echo "Será un día muy productivo";
    } elseif ($resultado >= 0.6) {
        echo "Será un día productivo";
    } elseif ($resultado >= 0.3) {
        echo "Será un día regular";
    } else {
        echo "Será un día poco productivo";
    }
}
?>

<form method="POST">
    Horas de sueño (0-1): <input type="number" name="horaSueño" step="0.1"><br>
    Alimentación (0-1): <input type="number" name="alimentacion" step="0.1"><br>
    Motivación (0-1): <input type="number" name="motivacion" step="0.1"><br>
    <button type="submit">¿Qué tan productivo será mi día?</button>
</form>
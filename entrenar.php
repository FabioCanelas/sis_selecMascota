<?php
require 'perceptron.php';

$p = new Perceptron();

// Datos de entrenamiento
$datos = [
    [1.0, 1.0, 1.0, 1.0],   // Muy productivo
    [0.7, 0.8, 0.6, 0.8],   // Productivo
    [0.5, 0.5, 0.4, 0.5],   // Regular
    [0.2, 0.2, 0.1, 0.1],   // Poco productivo
];

$mascotas = ['Muy productivo', 'Productivo', 'Regular', 'Poco productivo'];
$epochs   = 10;

for ($e = 1; $e <= $epochs; $e++) {
    echo "<h3>Epoch $e</h3>";
    echo "<table border='1'>
            <tr>
                <th>Nivel</th>
                <th>Predicción</th>
                <th>Correcto</th>
                <th>Error</th>
            </tr>";

    foreach ($datos as $i => $dato) {
        $pred  = round($p->predecir($dato[0], $dato[1], $dato[2]), 4);
        $error = round($p->entrenar($dato[0], $dato[1], $dato[2], $dato[3]), 4);

        echo "<tr>
                <td>{$mascotas[$i]}</td>
                <td>$pred</td>
                <td>{$dato[3]}</td>
                <td>$error</td>
              </tr>";
    }

    echo "</table>";
    echo "W1={$p->w1} | W2={$p->w2} | W3={$p->w3} | Bias={$p->bias}<br><br>";
}

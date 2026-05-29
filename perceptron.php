<?php
if (class_exists('Perceptron')) return;
class Perceptron
{
    public $w1, $w2, $w3, $bias, $lr;

    public function __construct()
    {
        $this->w1   = 0.4;
        $this->w2   = 0.3;
        $this->w3   = 0.3;
        $this->bias = 0.1;
        $this->lr   = 0.1;
    }

    public function predecir($x1, $x2, $x3)
    {
        return ($x1 * $this->w1) + ($x2 * $this->w2) + ($x3 * $this->w3) + $this->bias;
    }

    public function entrenar($x1, $x2, $x3, $correcto)
    {
        $prediccion = $this->predecir($x1, $x2, $x3);
        $error      = $correcto - $prediccion;

        // Ajustar pesos
        $this->w1   += $this->lr * $error * $x1;
        $this->w2   += $this->lr * $error * $x2;
        $this->w3   += $this->lr * $error * $x3;
        $this->bias += $this->lr * $error;

        return $error;
    }
}

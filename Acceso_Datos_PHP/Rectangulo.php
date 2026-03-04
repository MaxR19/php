<?php

require_once "Cuadrado.php";

class Rectangulo extends Cuadrado
{
    private $altura;

    public function __construct($b = 1, $a = 1)
    {
        parent::__construct($b);
        $this->altura = $a;
    }


    public function getBase()
    {
        return $this->base;
    }

    public function getAltura()
    {
        return $this->altura;
    }

    public function setBase($base)
    {
        $this->base = $base;
    }

    public function setAltura($altura)
    {
        $this->altura = $altura;
    }

    public function getSuperficie()
    {
        return parent::getBase() * $this->altura;
    }
}

$cuadrado = new Cuadrado();
$cuadrado->setBase(5);
echo "La superficie del cuadrado es: " . $cuadrado->getSuperficie() . "<br/>";

$rectangulo1 = new Rectangulo();
$rectangulo1->setBase(10);
$rectangulo1->setAltura(3);

echo "El rectángulo de " . $rectangulo1->getBase() . " * " . $rectangulo1->getAltura();
echo " tiene una superficie de " . $rectangulo1->getSuperficie();

$rectangulo2 = new Rectangulo(8);
echo " tiene una superficie de " . $rectangulo2->getSuperficie() . "<br/>";

<?php

class Cuadrado
{
    protected $base;

    public function getBase()
    {
        return $this->base;
    }

    public function getSuperficie()
    {
        return $this->base * $this->base;
    }
}

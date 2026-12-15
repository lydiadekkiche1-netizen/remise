<?php

class Remise
{
    private float $remise;

    public function __construct(float $remise = 0.10)
    {
        $this->remise = $remise;
    }

    public function calcul(float $montant): float
    {
        return $montant * $this->remise;
    }
} 
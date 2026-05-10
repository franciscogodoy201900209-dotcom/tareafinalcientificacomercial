<?php

class CalculadoraIMC {
    private float $peso;
    private float $altura; // En metros

    public function __construct(float $peso, float $altura) {
        $this->peso = $peso;
        $this->altura = $altura;
    }

    public function calcular(): float {
        if ($this->altura <= 0 || $this->peso <= 0) {
            return 0.0;
        }
        $imc = $this->peso / ($this->altura * $this->altura);
        return round($imc, 2);
    }

    public function obtenerCategoria(): string {
        $imc = $this->calcular();
        
        if ($imc <= 0) {
            return "Datos inválidos";
        } elseif ($imc < 18.5) {
            return "Bajo peso";
        } elseif ($imc >= 18.5 && $imc < 24.9) {
            return "Peso normal";
        } elseif ($imc >= 25 && $imc < 29.9) {
            return "Sobrepeso";
        } elseif ($imc >= 30 && $imc < 34.9) {
            return "Obesidad grado 1";
        } elseif ($imc >= 35 && $imc < 39.9) {
            return "Obesidad grado 2";
        } else {
            return "Obesidad grado 3 (Mórbida)";
        }
    }

    public function obtenerClaseColor(): string {
        $categoria = $this->obtenerCategoria();
        switch ($categoria) {
            case "Bajo peso":
                return "warning";
            case "Peso normal":
                return "success";
            case "Sobrepeso":
                return "warning";
            case "Obesidad grado 1":
            case "Obesidad grado 2":
            case "Obesidad grado 3 (Mórbida)":
                return "danger";
            default:
                return "secondary";
        }
    }
}

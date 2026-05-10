<?php

class CalculadoraPromedio {
    private array $notas; // Formato: [['nota' => X, 'creditos' => Y], ...]

    public function __construct() {
        $this->notas = [];
    }

    public function agregarNota(float $nota, int $creditos): void {
        if ($nota >= 0 && $nota <= 100 && $creditos > 0) {
            $this->notas[] = [
                'nota' => $nota,
                'creditos' => $creditos
            ];
        }
    }

    public function calcularPromedioPonderado(): float {
        if (empty($this->notas)) {
            return 0.0;
        }

        $sumaProductos = 0;
        $sumaCreditos = 0;

        foreach ($this->notas as $item) {
            $sumaProductos += ($item['nota'] * $item['creditos']);
            $sumaCreditos += $item['creditos'];
        }

        if ($sumaCreditos === 0) return 0.0;

        return round($sumaProductos / $sumaCreditos, 2);
    }

    public function obtenerEstado(float $notaMinimaAprobacion = 60.0): string {
        $promedio = $this->calcularPromedioPonderado();
        if (empty($this->notas)) return 'Sin datos';
        
        if ($promedio >= $notaMinimaAprobacion) {
            return 'Aprobado';
        } else {
            return 'Reprobado';
        }
    }

    public function obtenerClaseColor(float $notaMinimaAprobacion = 60.0): string {
        $estado = $this->obtenerEstado($notaMinimaAprobacion);
        if ($estado === 'Aprobado') {
            return 'success';
        } elseif ($estado === 'Reprobado') {
            return 'danger';
        }
        return 'secondary';
    }
}

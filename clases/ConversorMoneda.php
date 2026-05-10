<?php

class ConversorMoneda {
    private float $cantidad;
    private string $monedaOrigen;
    private string $monedaDestino;

    // Tasas de cambio aproximadas usando USD como base (1 USD = X)
    private array $tasas = [
        'USD' => 1.0,
        'EUR' => 0.92,
        'GBP' => 0.79,
        'JPY' => 150.25,
        'MXN' => 17.05,
        'COP' => 3950.00
    ];

    public function __construct(float $cantidad, string $monedaOrigen, string $monedaDestino) {
        $this->cantidad = $cantidad;
        $this->monedaOrigen = strtoupper($monedaOrigen);
        $this->monedaDestino = strtoupper($monedaDestino);
    }

    public function getMonedasSoportadas(): array {
        return array_keys($this->tasas);
    }

    public function calcularConversion(): ?float {
        if ($this->cantidad < 0) {
            return null; // Cantidad no válida
        }

        if (!isset($this->tasas[$this->monedaOrigen]) || !isset($this->tasas[$this->monedaDestino])) {
            return null; // Monedas no soportadas
        }

        // Convertir origen a USD base
        $enUsd = $this->cantidad / $this->tasas[$this->monedaOrigen];
        
        // Convertir de USD a destino
        $resultado = $enUsd * $this->tasas[$this->monedaDestino];
        
        return round($resultado, 2);
    }

    public function getNombreMoneda(string $codigo): string {
        $nombres = [
            'USD' => 'Dólar Estadounidense',
            'EUR' => 'Euro',
            'GBP' => 'Libra Esterlina',
            'JPY' => 'Yen Japonés',
            'MXN' => 'Peso Mexicano',
            'COP' => 'Peso Colombiano'
        ];
        return $nombres[$codigo] ?? $codigo;
    }
}

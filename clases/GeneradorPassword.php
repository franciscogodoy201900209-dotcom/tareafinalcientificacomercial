<?php

class GeneradorPassword {
    private int $longitud;
    private bool $incluirMayusculas;
    private bool $incluirNumeros;
    private bool $incluirSimbolos;

    private string $letrasMinusculas = 'abcdefghijklmnopqrstuvwxyz';
    private string $letrasMayusculas = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    private string $numeros = '0123456789';
    private string $simbolos = '!@#$%^&*()-_=+[]{}|;:,.<>?';

    public function __construct(int $longitud = 12, bool $mayusculas = true, bool $numeros = true, bool $simbolos = true) {
        // Asegurar una longitud segura mínima y máxima (por ejemplo, entre 8 y 64)
        $this->longitud = max(8, min(64, $longitud));
        $this->incluirMayusculas = $mayusculas;
        $this->incluirNumeros = $numeros;
        $this->incluirSimbolos = $simbolos;
    }

    public function generar(): string {
        $caracteresPermitidos = $this->letrasMinusculas;
        $passwordGenerada = '';
        
        // Para asegurar que al menos haya un caracter de cada tipo seleccionado
        $tiposIncluidos = [];
        $tiposIncluidos[] = $this->letrasMinusculas[random_int(0, strlen($this->letrasMinusculas) - 1)];

        if ($this->incluirMayusculas) {
            $caracteresPermitidos .= $this->letrasMayusculas;
            $tiposIncluidos[] = $this->letrasMayusculas[random_int(0, strlen($this->letrasMayusculas) - 1)];
        }
        
        if ($this->incluirNumeros) {
            $caracteresPermitidos .= $this->numeros;
            $tiposIncluidos[] = $this->numeros[random_int(0, strlen($this->numeros) - 1)];
        }
        
        if ($this->incluirSimbolos) {
            $caracteresPermitidos .= $this->simbolos;
            $tiposIncluidos[] = $this->simbolos[random_int(0, strlen($this->simbolos) - 1)];
        }

        // Rellenar el resto de la contraseña
        $caracteresRestantes = $this->longitud - count($tiposIncluidos);
        for ($i = 0; $i < $caracteresRestantes; $i++) {
            $index = random_int(0, strlen($caracteresPermitidos) - 1);
            $passwordGenerada .= $caracteresPermitidos[$index];
        }

        // Unir los requeridos con los aleatorios
        $passwordGenerada .= implode('', $tiposIncluidos);
        
        // Mezclar todos los caracteres para evitar patrones
        $passwordArray = str_split($passwordGenerada);
        shuffle($passwordArray);
        
        return implode('', $passwordArray);
    }

    public function evaluarFuerza(string $password): string {
        $score = 0;
        if (strlen($password) >= 12) $score++;
        if (preg_match('/[A-Z]/', $password)) $score++;
        if (preg_match('/[0-9]/', $password)) $score++;
        if (preg_match('/[^a-zA-Z0-9]/', $password)) $score++;

        if ($score <= 2) return 'Débil';
        if ($score === 3) return 'Buena';
        return 'Fuerte';
    }
}

<?php

class AnalizadorTexto {
    private string $texto;

    public function __construct(string $texto) {
        $this->texto = trim($texto);
    }

    public function getTexto(): string {
        return $this->texto;
    }

    public function contarCaracteres(): int {
        return mb_strlen($this->texto, 'UTF-8');
    }

    public function contarCaracteresSinEspacios(): int {
        return mb_strlen(str_replace(' ', '', $this->texto), 'UTF-8');
    }

    public function contarPalabras(): int {
        if (empty($this->texto)) return 0;
        // Separar por cualquier tipo de espacio o salto de línea
        $palabras = preg_split('/\s+/u', $this->texto, -1, PREG_SPLIT_NO_EMPTY);
        return count($palabras);
    }

    public function contarVocales(): int {
        $textoMin = mb_strtolower($this->texto, 'UTF-8');
        // Remover acentos para contar vocales fácilmente o incluirlos en el regex
        return preg_match_all('/[aeiouáéíóúäëïöü]/iu', $textoMin);
    }

    public function contarConsonantes(): int {
        $textoMin = mb_strtolower($this->texto, 'UTF-8');
        // Excluir vocales, números, espacios y signos de puntuación
        return preg_match_all('/[bcdfghjklmnñpqrstvwxyz]/iu', $textoMin);
    }

    public function estaVacio(): bool {
        return empty($this->texto);
    }

    public function analizarTodo(): array {
        return [
            'caracteres_total' => $this->contarCaracteres(),
            'caracteres_sin_espacios' => $this->contarCaracteresSinEspacios(),
            'palabras' => $this->contarPalabras(),
            'vocales' => $this->contarVocales(),
            'consonantes' => $this->contarConsonantes()
        ];
    }
}

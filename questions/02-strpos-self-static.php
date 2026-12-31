<?php

// strpos() retorna a posição da primeira ocorrência da string procurada.
// Aqui, "lar" começa na posição 0 de "laravel".
// Quando não encontra a string, strpos() retorna false.
// Como 0 é tratado como false, a condição abaixo imprime a mensagem.
if (!strpos("laravel", "lar")) {
    echo "não achou\n\n";
}

class A {
    public static function criar(): array {
        return [new self(), new static()];
    }
}

class B extends A {}

var_dump(B::criar());

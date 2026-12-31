<?php

// self é resolvido com base na classe onde o método foi declarado.
// static é resolvido em tempo de execução, com base em quem chamou o método.
class Pai {
    public static function quem() {
        echo "Pai, \n";
    }

    public static function testar() {
        self::quem();
        static::quem();
    }
}

class Filho extends Pai {
    public static function quem() {
        echo "Filho, \n";
    }
}

Filho::testar();

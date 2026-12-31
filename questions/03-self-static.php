<?php

class Animal {
    public static function criarSelf() {
        return new self(); // Sempre cria um Animal.
    }

    public static function criarStatic(){
        return new static(); // Cria a classe que chamou o método.
    }
}

class Dog extends Animal {}

$d1 = Dog::criarSelf();
$d2 = Dog::criarStatic();

var_dump($d1, $d2);

<?php

// Arrays são passados por valor: a alteração local não modifica o original.
// Objetos são passados por identificador: suas propriedades podem ser alteradas.
function mexer(array $a, object $o): void {
    $a[] = 2;
    $o->n = 2;
}

$lista = [1];
$obj = (object) ['n' => 1];

mexer($lista, $obj);
var_dump($lista, $obj);

// A referência permite modificar o array original.
function remexer(array &$a): void {
    $a[] = 2;
}

$lista2 = [1];
remexer($lista2);
var_dump($lista2);

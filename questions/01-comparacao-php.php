<?php

// var_dump() mostra informações sobre uma variável.

echo "php comparação entre strings numericas 10 e 1e1, 10 e 10.0 \n ";
var_dump("10" == "1e1");
var_dump("10" == "10.0");

// O PHP reconhece as strings como numéricas e compara seus valores.
// 1e1 equivale a 1 * 10^1, ou seja, 10.
// var_dump("10" === "1e1") retorna false.

echo "comparação entre null == false \n ";
var_dump(null == false);

echo "comparação entre null === false \n";
var_dump(null === false);

echo "comparação entre 0 == string a \n";
var_dump(0 == "a");

// No PHP 8, a comparação entre número e string não numérica retorna false.
// Em versões anteriores ao PHP 8, a string podia ser convertida para número.

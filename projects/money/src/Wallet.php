<?php

namespace App\src;

class Wallet {
    private int $id;
    private string $name;
    private Money $balance;

    public function __construct($name, $balance){
        $this->name = $name;
        $this->balance = $balance;
        $this->id = random_int(1, 1000); // dps penso em outra coisa
    }

    public function addMoney(Money $amount) : void {
        $this->balance->add($amount);
    }

    public function subMoney(Money $amount) : void {
        $this->balance->subtract($amount);
    }

    public function transferMoney(){

    }

    

    public function getId() : int { return $this->id; }
    public function getName() : string { return $this->name; }
    public function getBalance() : Money { return $this->balance; }

    public function setId(int $id) : void { $this->id = $id; }
    public function setName(string $name) : void { $this->name = $name; }
    public function setBalance(Money $balance) : void { $this->balance = $balance; }

}


?>
<?php
namespace Money\src;

use InvalidArgumentException;

final readonly class Money {
    public int $cents;

    private function __construct(int $cents){
        if ($cents < 0) {
            throw new InvalidArgumentException("Valor negativo");
        }
        $this->cents = $cents;
    }

    public static function fromCents(int $cents) : self {
        // crie uma nova instancia da classe Money
        // passando $cents para o construtor
        return new self($cents);
    }


    public function add(Money $money) : self {
        return new self($this->cents + $money->cents);
    }

    public function subtract(Money $money) : self {
        return new self($this->cents - $money->cents);
    }

    public function isLessThan(Money $money) : bool {
        return $this->cents < $money->cents;
    }

}
//$money = Money::fromCents(23);
//var_dump($money);


?>


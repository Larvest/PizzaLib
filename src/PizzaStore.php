<?php

declare(strict_types=1);

namespace Kouratea\PizzaLib;

use InvalidArgumentException;

class PizzaStore
{
    public function orderPizza(string $type): Pizza
    {
        $pizza = $this->createPizza($type);

        $pizza->prepare();
        $pizza->cut();

        return $pizza;
    }

    protected function createPizza(string $type): Pizza
    {
        return match ($type) {
            'cheese' => new Pizza('Сырная', 'сливочный', ['сыр']),
            default => throw new InvalidArgumentException("Неизвестный тип пиццы: $type"),
        };
    }
}

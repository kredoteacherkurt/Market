<?php

require_once 'Market.php';

class Fruit extends Market
{
    private $color;
    private $taste;

    public function __construct($store_name, $product_name, $price, $color, $taste)
    {
        $this->store_name = $store_name;
        $this->product_name = $product_name;
        $this->price = $price;
        $this->color = $color;
        $this->taste = $taste;
    }
    public function announce()
    {
        return  "Today's special: A {$this->color} {$this->product_name} that tastes {$this->taste} for just \${$this->price}!<br>";
    }
    public function displayDetails()
    {
        return "Price: \${$this->price}
            <br>Color: {$this->color}
            <br>Taste: {$this->taste}<br>
            ";
    }
}

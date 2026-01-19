<?php
require_once 'Market.php';

class Meat extends Market
{
    private $animal_type;
    private $cut;


    public function __construct($store_name, $product_name, $price, $animal_type, $cut)
    {
        $this->store_name = $store_name;
        $this->product_name = $product_name;
        $this->price = $price;
        $this->animal_type = $animal_type;
        $this->cut = $cut;
    }

    public function announce()
    {
        return "Enjoy our premium {$this->cut} from fresh {$this->animal_type} at just \${$this->price}!<br>";
    }
    public function displayDetails()
    {
        return "Price: \${$this->price}
            <br>Animal Type: {$this->animal_type}
            <br>Cut: {$this->cut}<br>
            ";
    }
}

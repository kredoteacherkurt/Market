<?php 

require_once 'Fruit.php';
require_once 'Meat.php';

$tina_store = new Fruit("Tina's Tropical Fruits", "Mango", 2.99, "Golden Yellow", "Sweet and Juicy");
$albert_store = new Meat("Albert's Butchery", "Beef Steak", 15.49, "Beef", "Ribeye");

echo $tina_store->openStore();
echo $tina_store->announce();
echo $tina_store->displayDetails();

echo "<hr>";

echo $albert_store->openStore();
echo $albert_store->announce();
echo $albert_store->displayDetails();

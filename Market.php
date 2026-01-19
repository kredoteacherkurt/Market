<?php


class Market
{
    protected $store_name;
    protected $product_name;
    protected $price;


    public function openStore()
    {
        return "<b>{$this->store_name}</b> is now open! Selling fresh {$this->product_name}.<br>";
    }

    
}

<?php

class Product {

public string $title;
public int $price;

  public function __construct(string $title = "Produit", int $price = 0) {
        $this->title = $title;
        $this->price = $price;
    }

public function titlePrice($t,$p){

    $this->title =$t;
    $this->price = $p;


} 



}



?>
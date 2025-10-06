<?php

require_once __DIR__ . '/../models/Product.php';


class ProductController {

public function titlePrice(){

    $product = new Product();
    
    $product->titlePrice("PRODUIT ", 999);

 require __DIR__ . '/../views/ProductView.php';
} 

public function ListeProduits(){

    $p1 = new Product(" Produit 1", 20);
    $p2 = new Product(" Produit 2", 30);
    $p3 = new Product(" Produit 3", 40);
      
    $products= [$p1, $p2, $p3];


  require_once __DIR__ . '/../views/productListView.php';
}

}

    // $products = [
    //     new Product(" Produit 1 -", 10),
    //      new Product(" Produit 2 -", 10),
    //       new Product(" Produit 3 -", 10)
    // ];



?>







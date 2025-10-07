<?php

require_once __DIR__ . '/../models/Product.php';


class ProductController {

  public $produitsDao;

  public function __construct($produitsDao){
    $this->produitsDao = $produitsDao;
  }


public function displayAllProduits(){
$produits = $this->produitsDao->getAllProduits();


  require_once __DIR__ . '/../views/productListView.php';
}


public function getProduit(){

if(isset($_GET['id'])){
   $id =$_GET['id'];

$product =$this->produitsDao->getProduitsById($id);

 require_once __DIR__ . '/../views/productView.php'; 
}

}

}

?>







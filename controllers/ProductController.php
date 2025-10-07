<?php

require_once __DIR__ . '/../models/Product.php';


class ProductController {
  public $produitsDao;

  public function __construct($produitsDao){

    $this->produitsDao = $produitsDao;
  }
  // --------------------------------------------afficher liste produits-----------------------------------------------------

public function displayAllProduits(){
$produits = $this->produitsDao->getAllProduits();

  require_once __DIR__ . '/../views/productListView.php';
}

// --------------------------------------------------afficher un seul produit------------------------------------------------

public function getProduit(){

if(isset($_GET['id'])){
   $id =$_GET['id'];

$product =$this->produitsDao->getProduitsById($id);

 require_once __DIR__ . '/../views/productView.php'; 
}

}

// --------------------------------------------------------supprimer un uproduit---------------------------------------------

public function supprimerProduit(){

  if(isset($_GET['id'])){
    $id=$_GET['id'];

    $supprimerProduit =$this->produitsDao->deleteProduitById($id);
    header('location:index.php?page=product'); exit;

  }
  
}

}

?>







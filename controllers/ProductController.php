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

    $this->produitsDao->deleteProduitById($id);
    header('location:index.php?page=product'); exit;

  }
  
}

// ----------------------------------------------- ajouter produit-------------------------------------------------------

public function ajouterProduitController(){

if(isset($_POST["nom"], $_POST["prix"], $_POST["details"])){
$nom = $_POST["nom"];
$prix = $_POST["prix"];
$details = $_POST["details"];

$this->produitsDao->ajouterProduit($nom, $prix, $details);

header('Location: index.php?page=product&action=displayAllProduits'); exit;


}

}

}

?>

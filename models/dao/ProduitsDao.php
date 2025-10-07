<?php

class ProduitsDao{

    private PDO $pdo;

public function __construct(PDO $pdo){

$this->pdo = $pdo;

}

public function getAllproduits(){

$querry = "SELECT * FROM `produits`";
$stmt= $this->pdo->prepare($querry);
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$produits = [];
foreach ($data as $produit){

    $produit =new Product($produit["ID"], $produit["NOM"], $produit["PRIX"], $produit["DETAILS"]);

    $produits[]= $produit;
}
return $produits;
}


public function getProduitsById($id){

$query = "SELECT * FROM `produits` WHERE  `id` =? ";
$stmt= $this->pdo->prepare($query);
$stmt->execute([$id]);
$dataproduit= $stmt->fetch(PDO::FETCH_ASSOC);
// echo 'coucou';


    $product = new Product($dataproduit["ID"], $dataproduit["NOM"], $dataproduit["PRIX"], $dataproduit["DETAILS"]);

return $product;

}

}
?>
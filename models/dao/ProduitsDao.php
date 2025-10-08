<?php

class ProduitsDao{

    private PDO $pdo;

public function __construct(PDO $pdo){

$this->pdo = $pdo;

}
// --------------------------------------------afficher(prendre) liste produits-------------------------------------------------------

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

// --------------------------------------------------afficher(recuperer) un seul produit-------------------------------------------------

public function getProduitsById($id){

$query = "SELECT * FROM `produits` WHERE  `id` = ? ";
$stmt= $this->pdo->prepare($query);
$stmt->execute([$id]);
$dataproduit= $stmt->fetch(PDO::FETCH_ASSOC);

    $product = new Product($dataproduit["ID"], $dataproduit["NOM"], $dataproduit["PRIX"], $dataproduit["DETAILS"]);

return $product;
}

// --------------------------------------------------------supprimer un uproduit(id)----------------------------------------------

public function deleteProduitById($id){

    $query="DELETE from `produits` WHERE `id` = :id ";
    $stmt = $this->pdo->prepare($query);

    return $stmt->execute([":id"=>$id]);
}

// ----------------------------------------------- ajouter un produit-------------------------------------------------------

public function ajouterProduit($nom, $prix, $details){

    $query="INSERT INTO `produits`(nom, prix, details) VALUES(:nom, :prix, :details)";

    $stmt = $this->pdo->prepare($query);

    return $stmt->execute([":nom" => $nom, ":prix" => $prix, ":details" => $details]);
}


}



?>
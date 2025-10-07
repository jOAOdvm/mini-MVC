<?php

class Product {

public int $id;
public string $nom;
public int $prix;
public string $details;

  public function __construct($id, $nom, $prix, $details) {
        
        $this->id = $id;
        $this->nom = $nom;
        $this->prix = $prix;
        $this->details= $details;
    }


}



?>
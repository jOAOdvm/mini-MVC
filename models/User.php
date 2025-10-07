<?php

class User{


public int $id;
public string $nom;
public string $prenom;
public int $age;
public string $description;


public function __construct($id, $nom, $prenom, $age, $description)
{
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->age = $age;
        $this->description = $description;

}



}



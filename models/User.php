<?php

class User{

// public int $name;
// public string $description;
// public int $age;
public int $id;
public string $nom;
public string $prenom;


// public function __construct(string $name= "presentation", string $description = "details", int $age=10)
// {
    
//     $this->name = $name;
//     $this->description = $description;
//     $this->age =$age;
// }

public function __construct($id, $nom, $prenom)
{
       $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
}

public function name($n, $des ,$age ){

    $this->name = $n;
$this->description = $des;
$this->age = $age;
}


}



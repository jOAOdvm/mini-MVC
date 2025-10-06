<?php

class User{

public string $name;
public string $description;
public int $age;

public function __construct(string $name= "presentation", string $description = "details", int $age=10)
{
    
    $this->name = $name;
    $this->description = $description;
    $this->age =$age;
}



public function name($n, $des ,$age ){

    $this->name = $n;
$this->description = $des;
$this->age = $age;
}


}


?>
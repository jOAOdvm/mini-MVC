<?php

class UserDao{

private PDO $pdo;

public function __construct(PDO $pdo){

$this->pdo = $pdo;

}

public function getAllusers(){

$querry = "SELECT * FROM `user`";
$stmt= $this->pdo->prepare($querry);
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);


$users=[];
foreach ($data as $user){

    $user = new User($user["ID"],$user["NOM"],$user["PRENOM"]);
$users[]= $user;

}
return $users;

}



}


?>
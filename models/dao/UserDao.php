<?php

class UserDao{

private PDO $pdo;

public function __construct(PDO $pdo){

$this->pdo = $pdo;

}
// ------------------------------------------afficher liste users---------------------------------------------------------

public function getAllusers(){

$querry = "SELECT * FROM `user`";
$stmt= $this->pdo->prepare($querry);
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$users=[];
foreach ($data as $user){

    $user = new User($user["ID"],$user["NOM"],$user["PRENOM"], $user["AGE"], $user["DESCRIPTION"]);

$users[]= $user;
}
return $users;
}

// ---------------------------------------------afficher un seul user-----------------------------------------------------

public function getUsersById($id){

$query="SELECT * FROM `user` WHERE `id` = ? ";
$stmt = $this->pdo->prepare($query);
$stmt->execute([$id]);
$datauser=$stmt->fetch(PDO::FETCH_ASSOC);

$user = new User($datauser["ID"], $datauser["NOM"], $datauser["PRENOM"], $datauser["AGE"], $datauser["DESCRIPTION"]);

return $user;
}

// ----------------------------------------------- supprimer un user-------------------------------------------------------

public function deleteUserById($id){

    $query="DELETE FROM `user` WHERE `id` = :id ";
    $stmt = $this->pdo->prepare($query);

    return $stmt->execute([":id"=> $id]);
    
}

// ----------------------------------------------- ajouter un utilisateur-------------------------------------------------------

public function ajouterUser($nom, $prenom, $age, $description){

   $query="INSERT INTO `user`(nom, prenom, age, description) VALUES (:nom, :prenom, :age, :description)";

    $stmt = $this->pdo->prepare($query);

    return $stmt->execute([":nom" => $nom, ":prenom" => $prenom, ":age"=>$age, ":description" => $description]);




}

}


?>
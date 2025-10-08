<?php

require __DIR__ . '/../models/User.php';


class UserController{
 public $userDao;

    public function __construct($userDao){

        $this->userDao = $userDao;
    }
// ------------------------------------------afficher liste users---------------------------------------------------------
    

 public function displayAllUsers() {
 $users =  $this->userDao->getAllUsers();

 require __DIR__ . '/../views/userListViews.php';
}

// ---------------------------------------------afficher un seul user-----------------------------------------------------

public function getUser(){

if(isset($_GET['id'])){
    $id=$_GET['id'];

$user = $this->userDao->getUsersById($id);


require_once __DIR__ . '/../views/userView.php';
}

}

// ----------------------------------------------- supprimer un user-------------------------------------------------------

public function supprimerUser(){

if(isset($_GET['id'])){
    $id=$_GET['id'];

$this->userDao->deleteUserById($id);
header('location:index.php?page=user'); exit;

}
require __DIR__ . '/../views/userListViews.php';
}

// ----------------------------------------------- ajouter user-------------------------------------------------------

 public function ajouterUserController(){

    if(isset($_POST["nom"], $_POST["prenom"], $_POST["age"], $_POST["description"])){
        $nom = $_POST["nom"];
        $prenom = $_POST["prenom"];
        $age = $_POST["age"];
        $description = $_POST["description"];
        
 $this->userDao->ajouterUser($nom, $prenom, $age, $description);

header('Location: index.php?page=user&action=displayAllUsers'); exit; //ligne trouvée grace a mon oncle GEPETO.(alors que , ligne 45 )

}

}

}

?>
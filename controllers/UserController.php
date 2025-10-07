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

$supprimerUser = $this->userDao->deleteUserById($id);
header('location:index.php?page=user'); exit;


}


}


}

?>
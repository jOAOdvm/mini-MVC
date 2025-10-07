<?php

require __DIR__ . '/../models/User.php';


class UserController{
 public $userDao;

    public function __construct($userDao){
        $this->userDao = $userDao;
    }

    

 public function displayAllUsers() {
 $users =  $this->userDao->getAllUsers();

 require __DIR__ . '/../views/userListViews.php';
}

public function getUser(){

if(isset($_GET['id'])){
    $id=$_GET['id'];

$user = $this->userDao->getUsersById($id);


require_once __DIR__ . '/../views/userView.php';
}

}

}




?>
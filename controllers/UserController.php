<?php

require __DIR__ . '/../models/User.php';


class UserController{
 public $userDao;

    public function __construct($userDao)
    {
        $this->userDao = $userDao;
    }
 public function displayAllUsers()
    {


        $users =  $this->userDao->getAllUsers();

// public function name(){

// $user = new User();

// $user->name("nom" , "taille" , 30);

//     require __DIR__ . '/../views/userView.php';

// }
// public function listeUsers(){

// $us1 = new User("Poiu", "grand", 20);
// $us2 = new User("Tui", "petite", 50);
// $us3 = new User("Lopm", "grand", 9);

// $users = [$us1, $us2, $us3];




 require __DIR__ . '/../views/userListViews.php';
}



}




?>
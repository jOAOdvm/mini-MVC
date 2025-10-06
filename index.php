<?php

require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/ProductController.php';
 
require_once __DIR__ . '/dataBase.php';
require_once __DIR__ . '/models/dao/UserDao.php';

$pdo = DataBase::getConnection();
$userDao = new UserDao($pdo);
$users = $userDao->getAllUsers();
echo "<br>";
echo "<br>";
$page = htmlspecialchars($_GET['page']);
// $page = $_GET['page']?? 'home';
if ($page === 'user'){
$users = new UserController($userDao);
$users->displayAllUsers();



// $controllers->name();
}
// elseif($page === 'users'){
//     $controllers = new UserController();
//     $controllers->listeUsers();
// }
// ---------------------------------------------------------------
// elseif($page === 'product'){
// $product = new ProductController();
// $product->titlePrice();

// $page = $_GET['page'] ?? 'product';

// if($page === 'products'){
// $product =new ProductController();
// $product->ListeProduits();

// }else{
//     echo '<a href="?page=products"> LISTE DE PRODUITS</a></p> <br>' ;
// }

// }
// // -------------------------------------------------------------------
// elseif($page === 'products'){
// $product =new ProductController();
// $product->ListeProduits();
// echo '<a href="?page=product">PRODUITS</a> <br><br>
// <a href="http://localhost/MINI-MVC/"> Accueil </a> <br>';
// }
// else{
//     echo '<h1> Accueil </h1>
    
//     <p><a href="?page=user">UTILISATEUR</a> <br><br>
    
//     <a href="?page=users">LISTE UTILISATEURS</a> <br><br>

//     <a href="?page=product">PRODUITS</a> <br><br>
    
//     <a href="?page=products"> LISTE DE PRODUITS</a></p> <br>';
// }


// //instance pdo 3 paramettres 
// $pdo = new PDO("mysql:host=localhost;dbname=mini-mvc;","root","");//useranme , password

// //statement pour creer une requette 
// $query= "SELECT * FROM `user`";

// $stmt = $pdo->prepare($query);// reprend une requette sql ($query) avec la methode prepare()

// $stmt->execute();//on met la valeur utilisée (rentrée vrai valeur de id) par l'utilisateur 

// $data= $stmt->fetchAll(PDO::FETCH_ASSOC); //on recupere ($query= "SELECT * FROM `user` ";)//definir comment recuperer la donnée
// // fetchall pour tout recuperer 

// var_dump($data);



?>
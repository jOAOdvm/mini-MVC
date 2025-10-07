<?php

require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/ProductController.php';
 
require_once __DIR__ . '/dataBase.php';
require_once __DIR__ . '/models/dao/UserDao.php';
require_once __DIR__ . '/models/dao/ProduitsDao.php';



$pdo = DataBase::getConnection();
$page = htmlspecialchars($_GET['page']);
// ----------------------------------------------------------------
$produitsDao = new ProduitsDao($pdo);
$produits = $produitsDao->getAllProduits();
echo "<br>";
echo "<br>";
//------------------------------------------------------------------
$userDao = new UserDao($pdo);
$users = $userDao->getAllUsers();
echo "<br>";
echo "<br>";
// -----------------------------------------------------------------

$page = $_GET['page']?? 'home';
$action = $_GET['action']?? null;

if ($page === 'user'){

$users = new UserController($userDao);
if($action === 'displayAllUsers'){
$users->displayAllUsers();
}elseif($action === 'displayOneUser'){
    $users->getUser();
}
 echo '<a href="?page=product&action=displayAllProducts">PRODUITS de Joao</a> <br><br>';
}

// ----------------------------------------------------------------------

if($page === 'product'){

$produits = new ProductController($produitsDao);

if($action === 'displayAllProducts'){
$produits->displayAllProduits();
}elseif($action === 'displayOneProduct'){
$produits->getProduit();
}

echo '<a href="?page=user&action=displayAllUsers">UTILISATEUR</a> <br><br>';
}


// echo '<a href="?page=product&action=diplayAllProducts"> LISTE DE PRODUITS</a>';
// if ($page === 'products'){
// $produits = new ProductController($produitsDao);
// $produits->getProduit();

// }





?>
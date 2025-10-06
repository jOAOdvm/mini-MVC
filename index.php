<?php

require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/ProductController.php';
 


$page = $_GET['page'] ?? 'home';

if ($page === 'user'){
$controllers = new UserController();
$controllers->name();
}
elseif($page === 'users'){
    $controllers = new UserController();
    $controllers->listeUsers();
}
// ---------------------------------------------------------------
elseif($page === 'product'){
$product = new ProductController();
$product->titlePrice();

$page = $_GET['page'] ?? 'product';

if($page === 'products'){
$product =new ProductController();
$product->ListeProduits();
 
}else{
    echo '<a href="?page=products"> LISTE DE PRODUITS</a></p> <br>' ;
}

}
// --------------------------------------------------------------------
elseif($page === 'products'){
$product =new ProductController();
$product->ListeProduits();
echo '<a href="?page=product">PRODUITS</a> <br><br>
<a href="http://localhost/MINI-MVC/"> Accueil </a> <br>';
}
else{
    echo '<h1> Accueil </h1>
    
    <p><a href="?page=user">UTILISATEUR</a> <br><br>
    
    <a href="?page=users">LISTE UTILISATEURS</a> <br><br>

    <a href="?page=product">PRODUITS</a> <br><br>
    
    <a href="?page=products"> LISTE DE PRODUITS</a></p> <br>';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableaux Articles</title>
</head>
<body>
<h1> Produits : </h1>
    <ul>
 <?php foreach ($produits as $produit): ?>
  
   <li> <?= htmlspecialchars($produit->nom, ENT_QUOTES, 'UTF-8') ?> -</li>

    <li><?= htmlspecialchars($produit->prix, ENT_QUOTES, 'UTF-8') ?> €</li> 
<a href="index.php?page=product&action=displayOneProduct&id=<?= htmlspecialchars($produit->id) ?>">Description||</a>

<!-- <input type="text" id="" name=""/> -->
<a href="index.php?page=product&action=delete&id=<?= htmlspecialchars($produit->id) ?>">||Supprimer</a>
<?php endforeach; ?>
    </ul>

 =============================================================================================

<form action='index.php?page=product&action=ajouterProduit' method='post'>
<h3>Ajouter un Utilisateur</h3>
  <div>
 
    <input type="text" name='nom' placeholder="Nom" required/>
  </div><br>
  
  <div>
    
    <input type="number" name='prix' placeholder="Prix" required/>
  </div><br>

   <div>
    
    <textarea type='texte' name='details' placeholder="Details" required></textarea>
  </div><br>

  <div>

    
    <button type='submit' >Ajouter PRODUIT</button>

  </div>

</form>

</body>
</html> 
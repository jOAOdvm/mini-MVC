<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste Utilisateurs</title>
</head>
<body>
    <h1> Utilisateur : </h1>
    <ul><?php foreach ($users as $user): ?>
        <li>
          
             <?= htmlspecialchars($user->prenom, ENT_QUOTES, 'UTF-8') ?> -
             <?= htmlspecialchars($user->nom, ENT_QUOTES, 'UTF-8') ?>-
             <?= htmlspecialchars($user->age, ENT_QUOTES, 'UTF-8') .' ans'?>-
             <a href="index.php?page=user&action=displayOneUser&id=<?= htmlspecialchars($user->id) ?>"> || Description ||</a>
            <a href="index.php?page=user&action=delete&id=<?= htmlspecialchars($user->id) ?>">|| Supprimer ||</a>
        </li>
        <?php endforeach; ?>
    </ul>

  =============================================================================================

<form action='index.php?page=user&action=ajouterUser' method='post'>
<h3>Ajouter un Utilisateur</h3>
  <div>
 
    <input type="text" name='nom' placeholder="Nom" required/>
  </div><br>
  
  <div>
    
    <input type="text" name='prenom' placeholder="Prenom" required/>
  </div><br>

  <div>
    
    <input type='number' name='age' placeholder="Age" required/>
  </div><br>

   <div>
    
    <textarea type='texte' name='description' placeholder="Ddescription" required></textarea>
  </div><br>

  <div>

    
    <button type='submit' >Ajouter USER</button>

  </div>

</form>


</body>

</html>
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
             <?= htmlspecialchars($user->age, ENT_QUOTES, 'UTF-8') ?>-
             <a href="index.php?page=user&action=displayOneUser&id=<?= htmlspecialchars($user->id) ?>">Description</a><br>
            <a href="index.php?page=user&action=delete&id=<?= htmlspecialchars($user->id) ?>">Supprimer</a>
        </li>
        <?php endforeach; ?>
    </ul>
</body>
<!-- user&id=<?=$user->id ?>-->
</html>
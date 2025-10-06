<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste Utilisateurs</title>
</head>
<body>
    <h1> Utilisateurs </h1>
    <ul><?php foreach ($users as $user): ?>
        <li>
            <?= "id :". htmlspecialchars($user->id, ENT_QUOTES, 'UTF-8') ?> -
             <?= htmlspecialchars($user->prenom, ENT_QUOTES, 'UTF-8') ?> -
             <?= htmlspecialchars($user->nom, ENT_QUOTES, 'UTF-8') ?> 

        </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
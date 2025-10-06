<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableaux Articles</title>
</head>
<body>
<h1>Nos Produits : </h1>
    <ul>
<?php foreach ($products as $product): ?>
    <li><?= htmlspecialchars($product->title, ENT_QUOTES, 'UTF-8') ?> - 
    <?= htmlspecialchars($product->price, ENT_QUOTES, 'UTF-8') ?> €</li>
<?php endforeach; ?>
    </ul>
</body>
</html> 
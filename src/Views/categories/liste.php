<h1>Liste des catégories</h1>
<ul>
    <?php foreach ($categories as $categorie): ?>
        <li><?= htmlspecialchars($categorie->getNom()) ?></li>
    <?php endforeach; ?>
</ul>
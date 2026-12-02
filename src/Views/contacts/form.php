<h1>Ajouter un contact</h1>

<div class="errors">
    <ul>
       <?php foreach ($errors as $error): ?>
           <li><?= $error ?></li>
       <?php endforeach; ?>
    </ul>
</div>

<form method="POST" action="">
    <div class="form-group">
        <label for="nom">Nom *</label>
        <input type="text" id="nom" name="nom">
    </div>

    <div class="form-group">
        <label for="prenom">Prénom *</label>
        <input type="text" id="prenom" name="prenom">
    </div>

    <div class="form-group">
        <label for="email">Email *</label>
        <input type="email" id="email" name="email">
    </div>

    <div class="form-group">
        <label for="telephone">Téléphone</label>
        <input type="tel" id="telephone" name="telephone">
    </div>

    <button type="submit" class="btn">Enregistrer</button>
    <a href="index.php" class="btn">Annuler</a>
</form>
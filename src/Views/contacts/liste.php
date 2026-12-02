<h1>Liste des contacts</h1>

<a href="index.php?action=create" class="btn">Ajouter un contact</a>

<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($contacts as $contact): ?>
        <tr>
            <td><?= htmlspecialchars($contact->getNom()) ?></td>
            <td><?= htmlspecialchars($contact->getPrenom()) ?></td>
            <td><?= htmlspecialchars($contact->getEmail()) ?></td>
            <td><?= htmlspecialchars($contact->getTelephone()) ?></td>
            <td>
                <a href="index.php?action=edit&id=<?= htmlspecialchars($contact->getId()) ?>" class="btn">Modifier</a>
                <a href="index.php?action=delete&id=<?= htmlspecialchars($contact->getId()) ?>" class="btn btn-danger">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>

    </tbody>
</table>
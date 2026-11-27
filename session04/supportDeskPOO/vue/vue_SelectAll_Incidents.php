<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Priorité</th>
            <th>Statut</th>
            <th>Catégorie</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lesIncidents as $incident): ?>
            <tr>
                <td><?= (int) $incident['id'] ?></td>
                <td><?= htmlspecialchars($incident['titre'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($incident['priorite'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($incident['statut'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($incident['categorie'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
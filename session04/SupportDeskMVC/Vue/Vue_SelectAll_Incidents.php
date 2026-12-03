<?php if (!$lesIncidents): ?>
    <p>Vous n'avez aucun incident à afficher.</p>
<?php else: ?>
    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Priorité</th>
                <th>Catégorie</th>
                <th>Statut</th>
                <th>Bloquant</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lesIncidents as $incident): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars(
                            $incident['titre'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars(
                            $incident['priorite'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars(
                            $incident['categorie'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars(
                            $incident['statut'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>
                    <td>
                        <?= (int) $incident['bloquant'] === 1
                            ? 'Oui'
                            : 'Non' ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

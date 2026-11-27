<?php foreach($lesIncidents as $incident): ?>
<br>
<tr>
    <td><?= (int) $incident["id"] ?></td>
    <td><?= htmlspecialchars($incident["titre"]) ?></td>
    <td><?= htmlspecialchars($incident["priorite"]) ?></td>
</tr>
<?php endforeach; ?>
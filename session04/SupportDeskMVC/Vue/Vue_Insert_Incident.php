<form method="post" action="Index.php">
    <p>
        <label for="titre">Titre</label><br>
        <input
            type="text"
            id="titre"
            name="titre"
            maxlength="150"
            required
        >
    </p>

    <p>
        <label for="description">Description</label><br>
        <textarea
            id="description"
            name="description"
            rows="5"
            required
        ></textarea>
    </p>

    <p>
        <label for="priorite">Priorité</label><br>
        <select id="priorite" name="priorite" required>
            <option value="basse">Basse</option>
            <option value="normale" selected>Normale</option>
            <option value="haute">Haute</option>
        </select>
    </p>

    <p>
        <label for="categorie_id">Catégorie</label><br>
        <select id="categorie_id" name="categorie_id" required>
            <option value="">Choisir une catégorie</option>

            <?php foreach ($lesCategories as $categorie): ?>
                <option value="<?= (int) $categorie['id'] ?>">
                    <?= htmlspecialchars(
                        $categorie['libelle'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        <label>
            <input type="checkbox" name="bloquant" value="1">
            Incident bloquant
        </label>
    </p>

    <button type="submit" name="Valider">
        Créer l'incident
    </button>
</form>

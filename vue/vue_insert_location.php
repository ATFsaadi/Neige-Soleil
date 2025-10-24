<div class="container">
    <form method="post" class="form-with-image">
        <!-- Partie formulaire -->
        <div class="form-fields">
            <h3 class="text-center mb-4">Ajout d'une location</h3>

            <div class="form-group">
                <select id="idappart" name="idappart" required>
                    <?php foreach($appartements as $app): ?>
                        <option value="<?= $app['idappart'] ?>">
                            <?= htmlspecialchars($app['designation'] . " - " . $app['adresse']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <label for="idappart">Appartement :</label>
            </div>

            <div class="form-group">
                <select id="idclient" name="idclient" required>
                    <?php foreach($clients as $cli): ?>
                        <option value="<?= $cli['idclient'] ?>">
                            <?= htmlspecialchars($cli['nom'] . " " . $cli['prenom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <label for="idclient">Client :</label>
            </div>

            <div class="form-group">
                <input type="date" id="dateDebut" name="dateDebut" required>
                <label for="dateDebut">Date de début :</label>
            </div>

            <div class="form-group">
                <input type="date" id="dateFin" name="dateFin">
                <label for="dateFin">Date de fin :</label>
            </div>

            <div class="form-group">
                <textarea id="description" name="description" rows="4" placeholder="Ajouter une description..."></textarea>
                <label for="description">Description :</label>
            </div>

            <div class="d-flex">
                <button type="reset" class="btn btn-secondary">Annuler</button>
                <button type="submit" name="Valider" class="btn btn-primary">Valider</button>
            </div>
        </div>

        <!-- Partie image -->
        <div class="form-image">
            <img src="images/design/img1.jpg" alt="Ajout location">
        </div>
    </form>
</div>

<div class="container">
    <form method="post" class="form-with-image">
        <!-- Partie formulaire -->
        <div class="form-fields">
           <h3 class="text-center mb-4"><?= ($appartement == null) ? "Ajout un appartement" : "Modification d'un appartement" ?></h3>


            <div class="form-group">
                <input type="text" id="adresse" name="adresse" placeholder=" "
                    value="<?= ($appartement == null) ? '' : $appartement['adresse'] ?>" required>
                <label for="adresse">Adresse :</label>
            </div>

            <div class="form-group">
                <input type="number" id="surface" name="surface" placeholder=" "
                    value="<?= ($appartement == null) ? '' : $appartement['surface'] ?>" required>
                <label for="surface">Surface :</label>
            </div>

            <div class="form-group">
                <input type="text" id="designation" name="designation" placeholder=" "
                    value="<?= ($appartement == null) ? '' : $appartement['designation'] ?>" required>
                <label for="designation">Désignation :</label>
            </div>

            <div class="form-group">
                <select id="idproprio" name="idproprio" required>
                    <?php foreach($proprietaires as $p): ?>
                        <option value="<?= $p['idproprio'] ?>">
                            <?= htmlspecialchars($p['nom'] . " " . $p['prenom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <label for="idproprio">Propriétaire :</label>
            </div>

            <div class="d-flex">
                <button type="reset" class="btn btn-secondary">Annuler</button>
                <button type="submit"
                    <?= ($appartement == null)
                        ? 'name="Valider"' 
                        : 'name="Modifier"' ?>
                    class="btn btn-primary">
                    <?= ($appartement == null) ? 'Valider' : 'Modifier' ?>
                </button>
            </div>

            <?= ($appartement == null)
                ? ''
                : '<input type="hidden" name="idappart" value="' . $appartement['idappart'] . '">' ?>
        </div>

        <!-- Partie image -->
        <div class="form-image">
            <img src="images/design/appartement.jpg" alt="Ajout appartement">
        </div>
    </form>
</div>

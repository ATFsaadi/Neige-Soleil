<div class="container">
    <form method="post" class="form-with-image">
        <!-- Partie formulaire -->
        <div class="form-fields">
            <h3 class="text-center mb-4">Ajout d'un propriétaire</h3>

            <div class="form-group">
                <input type="text" id="nom" name="nom" placeholder=" " required>
                <label for="nom">Nom du propriétaire :</label>
            </div>

            <div class="form-group">
                <input type="text" id="prenom" name="prenom" placeholder=" " required>
                <label for="prenom">Prénom du propriétaire :</label>
            </div>

            <div class="form-group">
                <input type="email" id="email" name="email" placeholder=" " required>
                <label for="email">Email :</label>
            </div>

            <div class="form-group">
                <input type="text" id="adresse" name="adresse" placeholder=" " required>
                <label for="adresse">Adresse :</label>
            </div>

            <div class="d-flex">
                <button type="reset" class="btn btn-secondary">Annuler</button>
                <button type="submit" name="Valider" class="btn btn-primary">Valider</button>
            </div>
        </div>

        <!-- Partie image -->
        <div class="form-image">
            <img src="images/design/proprio.png" alt="Ajout propriétaire">
        </div>
    </form>
</div>

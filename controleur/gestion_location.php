<title>Gestion des Locations</title>

<?php
// Initialisation
$location = null;

// Gestion des actions (supprimer / éditer)
if (isset($_GET['action']) && isset($_GET['idlocation'])) {
    $action = $_GET['action'];
    $idlocation = $_GET['idlocation'];

    // Suppression
    switch ($action) {
        case "sup":
            $unControleur->delete_location($idlocation);
            header("Location: index.php?page=5");
            exit;
    }
}

// Récupérer toutes les appartements et clients pour les <select>
$appartements = $unControleur->selectAll_appartements();
$clients = $unControleur->selectAll_clients();

// Affichage du formulaire d'insertion
require_once("vue/vue_insert_location.php");

// Ajouter une nouvelle location
if (isset($_POST['Valider'])) {
    if (isset($_POST['idappart'], $_POST['idclient'], $_POST['dateDebut'], $_POST['dateFin'], $_POST['description'])) {
        $unControleur->insert_location($_POST);

        // Message de confirmation
        echo '<div style="text-align:center; color:green; font-weight:bold; font-family:Arial; margin-top:10px;">
                &#10004; Insertion réussie.
              </div>';

        // Recharger la liste des locations
        $leslocations = $unControleur->selectAll_locations();
    }
}

// Modifier une location existante
if (isset($_POST['Modifier'])) {
    if (isset($_POST['idlocation'], $_POST['idappart'], $_POST['idclient'], $_POST['dateDebut'], $_POST['dateFin'], $_POST['description'])) {
        $unControleur->update_location($_POST);
        header("Location: index.php?page=5");
        exit;
    }
}

// Filtrer les locations
if (isset($_POST['Filtrer']) && !empty($_POST['filtre'])) {
    $filtre = $_POST['filtre'];
    $leslocations = $unControleur->selectLike_location($filtre);
} else {
    $leslocations = $unControleur->selectAll_locations();
}

// Affichage de la liste des locations
require_once("vue/vue_select_location.php");
?>

<title>Gestion des Appartements</title>

<?php
$appartement = null;

// Vérifier si action edit ou sup existe
if (isset($_GET['action']) && isset($_GET['idappart'])) {
    $action = $_GET['action'];
    $idappart = (int)$_GET['idappart'];

    switch ($action) {
        case "sup":
            $unControleur->delete_appartement($idappart);
            header("Location: index.php?page=2");
            exit();
        case "edit":
            $appartement = $unControleur->selectWhere_appartement($idappart);
            break;
    }
}

// Récupérer tous les propriétaires pour le <select>
$proprietaires = $unControleur->selectAll_proprietaires();

// Formulaire ajout/modification
require_once("vue/vue_insert_appartement.php");

// Ajout appartement
if (isset($_POST['Valider'])) {
    $unControleur->insert_appartement($_POST);
    echo '<div style="text-align:center; color:green; font-weight:bold; font-family:Arial; margin-top:10px;">&#10004; Insertion réussie.</div>';
}

// Modification appartement
if (isset($_POST['Modifier'])) {
    $unControleur->update_appartement($_POST);
    header("Location: index.php?page=2");
    exit();
}

// Filtrer les appartements
if (isset($_POST['Filtrer'])) {
    $filtre = $_POST['filtre'];
    $lesAppartements = $unControleur->selectLike_appartement($filtre);
} else {
    $lesAppartements = $unControleur->selectAll_appartements();
}

// Affichage liste
require_once("vue/vue_select_appartement.php");
?>

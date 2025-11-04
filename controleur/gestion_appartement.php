<title>Gestion des Appartements</title>

<?php
require_once("controleur/controleur.class.php");
$unControleur = new Controleur();

$appartement = null;

// Gestion actions GET
if (isset($_GET['action'], $_GET['idappart'])) {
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

// Récupérer tous les propriétaires
$proprietaires = $unControleur->selectAll_proprietaires();

// Fonction simple pour upload d'image
function handleImageUpload($file){
    if(isset($file) && $file['error'] === UPLOAD_ERR_OK){
        $tmpName = $file['tmp_name'];
        $name = basename($file['name']);
        $targetDir = "images/biens/";
        if(!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        $imagePath = $targetDir . time() . "_" . $name;
        move_uploaded_file($tmpName, $imagePath);
        return $imagePath;
    }
    return null;
}

// Ajout appartement
if (isset($_POST['Valider'])) {
    if(!empty($_FILES['image']['name'])){
        $_POST['image'] = handleImageUpload($_FILES['image']);
    }
    $unControleur->insert_appartement($_POST);
    echo '<div style="text-align:center; color:green; font-weight:bold;">&#10004; Appartement ajouté.</div>';
}

// Modification appartement
if (isset($_POST['Modifier'])) {
    if(!empty($_FILES['image']['name'])){
        $_POST['image'] = handleImageUpload($_FILES['image']);
    } else {
        $_POST['image'] = $appartement['image'] ?? null;
    }
    $unControleur->update_appartement($_POST);
    header("Location: index.php?page=2");
    exit();
}

// Filtrage simple
if (isset($_POST['Filtrer'])) {
    $filtre = $_POST['filtre'];
    $lesAppartements = $unControleur->selectLike_appartement($filtre);
} else {
    $lesAppartements = $unControleur->selectAll_appartements();
}

// Affichage du formulaire et de la liste
require_once("vue/vue_insert_appartement.php");
require_once("vue/vue_select_appartement.php");
?>

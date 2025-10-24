<title> Gestion des appartement </title>

<?php
$appartement = null;
if (isset($_GET['action']) && isset($_GET['idappart'])) {
	$action = $_GET['action'];
	$idappart = $_GET['idappart'];

	switch ($action) {
		case "sup":
			$unControleur->delete_appartement($idappart);
			break;
		case "edit":
			$appartement = $unControleur->selectWhere_appartement($idappart);
			break;
	}
}
// Récupérer tous les propriétaires pour le <select>
$proprietaires = $unControleur->selectAll_proprietaires();

require_once("vue/vue_insert_appartement.php");

//ajout appartement
if (isset($_POST['Valider'])) {
	$unControleur->insert_appartement($_POST);
	echo '<div style="text-align:center; color:green; font-weight:bold; font-family:Arial; margin-top:10px;">&#10004; Insertion réussie.</div>';
}

//modifier un appartement
if (isset($_POST['Modifier'])) {
	$unControleur->update_appartement($_POST);
	//recharger la page 
	header("Location: index.php?page=2");
}

if (isset($_POST['Filtrer'])) {
	//filtrer les appartements par un like sur les champs 
	$filtre = $_POST['filtre'];
	$lesAppartements = $unControleur->selectLike_appartement($filtre);
} else {
	//afficher toutes les appartements 
	$lesAppartements = $unControleur->selectAll_appartements();
}

require_once("vue/vue_select_appartement.php");
?>
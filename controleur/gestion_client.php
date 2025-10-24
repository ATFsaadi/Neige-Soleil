<title> Gestion des Client </title>

<?php
	$Client = null; 
	if (isset($_GET['action']) && isset($_GET['idappart'])){
		$action = $_GET['action']; 
		$idappart = $_GET['idappart'];

		switch ($action){
			case "sup"  :
				$unControleur->delete_Client($idappart); 
				break;
			case "edit" : 
				$Client = $unControleur->selectWhere_Client($idappart); 
				break;
		}
	}
	// Récupérer tous les propriétaires pour le <select>
	$Clients = $unControleur->selectAll_Clients();

	require_once ("vue/vue_insert_Client.php");

	//ajout Client
	if(isset($_POST['Valider'])){
		$unControleur->insert_Client ($_POST);
		echo '<div style="text-align:center; color:green; font-weight:bold; font-family:Arial; margin-top:10px;">&#10004; Insertion réussie.</div>';
	}	

	//modifier un Client
	if(isset($_POST['Modifier'])){
		$unControleur->update_Client ($_POST);
		//recharger la page 
		header("Location: index.php?page=2");
	}	

	if(isset($_POST['Filtrer'])){
		//filtrer les Clients par un like sur les champs 
		$filtre = $_POST['filtre']; 
		$lesClients = $unControleur->selectLike_Client($filtre);
	}else {
		//afficher toutes les Clients 
		$lesClients = $unControleur->selectAll_Clients(); 
	}
	
	require_once("vue/vue_select_Client.php"); 
?>







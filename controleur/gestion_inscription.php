<?php
if(isset($_POST['inscrire'])) {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $mdp = $_POST['mdp'];
    
    $userExist = $unControleur->getModele()->select_user_by_email($email);
    
    if ($userExist) {
        echo "<p class='text-danger text-center mt-3'>Cet email est déjà utilisé.</p>";
    } else {
        $mdpHash = password_hash($mdp, PASSWORD_DEFAULT);
        $unControleur->getModele()->insertUser($nom, $prenom, $email, $mdpHash);
        echo "<p class='text-success text-center mt-3'>Inscription réussie ! Vous pouvez vous connecter.</p>";
    }
}

require_once("vue/vue_inscription.php");
?>

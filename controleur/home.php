<?php 

if(isset($_SESSION)) {
    // var_dump($_SESSION); Afficher la variable $_SESSION
    echo "Bienvenue, " . htmlspecialchars($_SESSION['prenom']) . " " . htmlspecialchars($_SESSION['nom']) . " !";
} else {
    echo "Bienvenue, invité !";
}
?>
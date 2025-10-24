<?php
require_once("modele/modele.class.php");

class Controleur
{
    // attributs (variable)
    private $unModele;

    //_ Constructeur
    public function __construct()
    {
        $this->unModele = new Modele();
    }

    //_ Accès au modèle (accesseur)
    public function getModele() {
        return $this->unModele;
    }

    //_ Vérification de connexion utilisateur
    public function verifConnexion()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit();
        }
    }


    //_ Gestion des Appartements


    // Insérer un appartement
    public function insert_appartement($tab)
    {
        $this->unModele->insert_appartement($tab);
    }

    // Sélectionner tous les appartements
    public function selectAll_appartements()
    {
        return $lesAppartements = $this->unModele->selectAll_appartements();
    }

    // Rechercher des appartements selon un filtre
    public function selectLike_appartement($filtre)
    {
        return $lesAppartements = $this->unModele->selectLike_appartement($filtre);
    }

    // Supprimer un appartement
    public function delete_appartement($idappart)
    {
        $this->unModele->delete_appartement($idappart);
    }

    // Mettre à jour un appartement
    public function update_appartement($tab)
    {
        $this->unModele->update_appartement($tab);
    }

    // Sélectionner un appartement spécifique
    public function selectWhere_appartement($idappart)
    {
        $unAppartement = $this->unModele->selectWhere_appartement($idappart);
    }


    //_ Gestion des Propriétaires


    // Insérer un propriétaire
    public function insert_proprietaire($tab)
    {
        $this->unModele->insert_proprietaire($tab);
    }

    // Sélectionner tous les propriétaires
    public function selectAll_proprietaires()
    {
        return $lesProprietaires = $this->unModele->selectAll_proprietaires();
    }

    // Rechercher des propriétaires selon un filtre
    public function selectLike_Proprietaire($filtre)
    {
        return $lesProprietaires = $this->unModele->selectLike_Proprietaire($filtre);
    }

    // Supprimer un propriétaire
    public function delete_Proprietaire($idappart)
    {
        $this->unModele->delete_Proprietaire($idappart);
    }

    // Mettre à jour un propriétaire
    public function update_Proprietaire($tab)
    {
        $this->unModele->update_Proprietaire($tab);
    }

    // Sélectionner un propriétaire spécifique
    public function selectWhere_Proprietaire($idappart)
    {
        $unProprietaire = $this->unModele->selectWhere_Proprietaire($idappart);
    }


    //_ Gestion des Clients


    // Insérer un client
    public function insert_client($tab)
    {
        $this->unModele->insert_client($tab);
    }

    // Sélectionner tous les clients
    public function selectAll_clients()
    {
        return $lesClients = $this->unModele->selectAll_clients();
    }

    // Rechercher des clients selon un filtre
    public function selectLike_Client($filtre)
    {
        return $lesClients = $this->unModele->selectLike_Client($filtre);
    }

    // Supprimer un client
    public function delete_Client($idappart)
    {
        $this->unModele->delete_Client($idappart);
    }

    // Mettre à jour un client
    public function update_Client($tab)
    {
        $this->unModele->update_Client($tab);
    }

    // Sélectionner un client spécifique
    public function selectWhere_Client($idappart)
    {
        $unClient = $this->unModele->selectWhere_Client($idappart);
    }


    //_ Gestion des Utilisateurs (Connexion)

    public function select_user($email, $mdp)
    {
        return $unUser = $this->unModele->select_user($email, $mdp);
    }
}

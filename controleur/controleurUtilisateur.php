<?php
 require_once 'modele/modeleTicket.php';
 require_once 'modele/modeleUtilisateur.php';

function afficherPageConnexion()
{
    require 'vue/connexion.php';
}

function afficherPageInscription()
{
    require 'vue/inscription.php';
}

function exigerConnexion(?string $role = null) {
    if (!isset($_SESSION['utilisateur'])) {
        header('Location: index.php?action=afficherPageConnexion');
        exit;
    }

    if ($role !== null && $_SESSION['utilisateur']['role'] !== $role) {
        http_response_code(403);
        exit('Accès refusé');
    }
}

function afficherPageAccueilEmploye(){
    exigerConnexion('Utilisateur');
    $mesTickets = ModeleTicket::obtenirTicketsUtilisateur($_SESSION['utilisateur']['idUtilisateur'])->fetchAll();
    require 'vue/accueilEmploye.php';
}


function afficherPageAccueilTechnicien()
{
    exigerConnexion('Technicien');
    $tickets = modeleTicket::obtenirTousLesTickets()->fetchAll();

    // pour les statistiques les statistiques
    $ticketsOuverts = 0;
    $ticketsEnCours = 0;
    $ticketsFermes = 0;

    foreach ($tickets as $ticket) {

        if ($ticket['etape'] == 'ouvert') {
            $ticketsOuverts++;
        }
        elseif ($ticket['etape'] == 'encours') {
            $ticketsEnCours++;
        }
        elseif ($ticket['etape'] == 'ferme') {
            $ticketsFermes++;
        }
    }

    // pour les les 5 premiers tickets dans les demandes
    $derniersTickets = array_slice($tickets, 0, 5);

    require 'vue/accueilTechnicien.php';
}



function validationInscription(){
    $erreurs = [];

    $prenom = trim($_POST['prenom'] ?? '');//recupere les variables du post si absent recupere un vide
    $nom = trim($_POST['nom'] ?? '');
    $courriel = trim($_POST['courriel'] ?? '');
    $motDePasse = $_POST['motDePasse'] ?? '';
    $confirmation = $_POST['confirmationMotDePasse'] ?? '';

    if(strlen($prenom) < 2 || strlen($prenom) > 50){
        $erreurs['prenom'] = 'le prénom doit contenir entre 2 et 50 carateres.';
    }

    if (strlen($nom) < 2 || strlen($nom) > 50) {
        $erreurs['nom'] = 'Le nom doit contenir entre 2 et 50 caractères.';
    }

    if (!filter_var($courriel, FILTER_VALIDATE_EMAIL) || strlen($courriel) > 100) {
        $erreurs['courriel'] = 'Veuillez saisir une adresse courriel valide.';
    }

    if (
        strlen($motDePasse) < 8 || strlen($motDePasse) > 64 ||
        !preg_match('/[A-Z]/', $motDePasse) ||
        !preg_match('/[a-z]/', $motDePasse) ||
        !preg_match('/[0-9]/', $motDePasse) ||
        !preg_match('/[^a-zA-Z0-9]/', $motDePasse)
    ) {
        $erreurs['motDePasse'] = 'Le mot de passe ne respecte pas les critères de sécurité.';
    }

    if ($motDePasse !== $confirmation) {
        $erreurs['confirmationMotDePasse'] = 'Les mots de passe ne sont pas identiques.';
    }

    if (!empty($erreurs)) {
        require 'vue/inscription.php';
        return;
    }


        // Vérifier si le courriel existe déjà
    $utilisateurExistant = ModeleUtilisateurs::obtenirUtilisateurParCourriel($courriel)->fetch();

    if ($utilisateurExistant) {
        $erreurs['courriel'] = 'Ce courriel est déjà utilisé.';
        require 'vue/inscription.php';
        return;
    }

    // Hacher le mot de passe
    $motDePasseHache = password_hash($motDePasse, PASSWORD_DEFAULT);

    // Inscrire l'utilisateur
    ModeleUtilisateurs::inscrireEmploye($nom,$prenom,$courriel,$motDePasseHache);

    // Redirection après inscription
    header('Location: index.php?action=afficherPageConnexion');
    exit;

    //validation temporaire,a supprimer tantot!!!
    $msgSucces = 'Toutes les validations sont réussies ! Le formulaire est valide.';



// Plus tard, nous enregistrerons les données en base de données
require 'vue/inscription.php';

}

function validationConnexion(){

    $erreurs = [];

    $courriel = trim($_POST['courriel'] ?? '');
    $motDePasse = $_POST['motDePasse'] ?? '';

    //filter_var pour valider le format du
    if (!filter_var($courriel, FILTER_VALIDATE_EMAIL)) {
        $erreurs['courriel'] = 'Veuillez saisir une adresse courriel valide.';
    }

    if (empty($motDePasse)) {
        $erreurs['motDePasse'] = 'Veuillez saisir votre mot de passe.';
    }
    return $erreurs;
}

function Connecter()
{
    $erreurs = validationConnexion();

    if(!empty($erreurs)){
        $_SESSION['erreurs'] = $erreurs;
        header('Location: index.php?action=afficherPageConnexion');
        exit;
    }
    $courriel = trim($_POST['courriel']);
    $utilisateur = ModeleUtilisateurs::obtenirUtilisateurParCourriel($courriel)->fetch();

    if (!$utilisateur || !password_verify($_POST['motDePasse'], $utilisateur['password_hash']) || !$utilisateur['is_active']) 
    {
        $_SESSION['erreurs'] = ['connexion' => 'Courriel ou mot de passe incorrect.'];
        header('Location: index.php?action=afficherPageConnexion');
        exit;
    }
     $_SESSION['utilisateur'] = 
        [
            'idUtilisateur' => (int)$utilisateur['id_user'],
            'courriel' => $_POST['courriel'],
            'prenom' => $utilisateur['first_name'],
            'nom' => $utilisateur['last_name'],
            'role'  => $utilisateur['role_name'],
        ];

    if ($utilisateur['role_name'] === 'Technicien') 
        {
            sleep(2);
        header('Location: index.php?action=afficherPageAccueilTechnicien');
    } else 
    {
        sleep(2);
        header('Location: index.php?action=afficherPageMesTickets');
    }
    exit;
}

function deconnecter()
{
    // $_SESSION = []; //vide les données.
    // Vider les données de la session
    session_unset();
     //le navigateur efface le cookie de session.
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    
    // Détruire la session pour déconnecter l'utilisateur
    session_destroy();
    // Rediriger vers la page d'accueil après la déconnexion
    header('Location: index.php?action=afficherPageConnexion');
    exit;
}
 ?>
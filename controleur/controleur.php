<?php
 require_once 'modele/modeleTicket.php';
 require_once 'modele/modeleUtilisateur.php';
 require_once 'modele/modeleEvenement.php';

 const ID_UTILISATEUR_TEST = 3;

function afficherPageConnexion()
{
    require 'vue/connexion.php';
}

function afficherPageInscription()
{
    require 'vue/inscription.php';
}

function afficherPageAccueilEmploye(){
    $mesTickets = ModeleTicket::obtenirTicketsUtilisateur(ID_UTILISATEUR_TEST)->fetchAll();
    require 'vue/accueilEmploye.php';
}


function afficherPageNouveauTicket()
{
     if (!isset($_SESSION['utilisateur'])) {
        header('Location: index.php?action=afficherPageConnexion');
        exit;
    }

    require 'vue/nouveauTicket.php';
}


function afficherPageMesTickets()
{
     // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur'])) {
        // Rediriger vers la page de connexion si l'utilisateur n'est pas connecté
        header('Location: index.php?action=afficherPageConnexion');
        exit;
    }
//seul le technicien peut voir sa page ainsi que l'utilisateur
      if ($_SESSION['utilisateur']['role'] !== 'Utilisateur') {
        header('Location: index.php?action=afficherPageConnexion');
        exit;
    }

    $idUtilisateur = $_SESSION['utilisateur']['idUtilisateur'];
    $mesTickets = ModeleTicket::obtenirTicketsUtilisateur($idUtilisateur)->fetchAll();

    // Liste complète, seulement pour les compteurs
    $tousMesTickets = ModeleTicket::obtenirTicketsUtilisateur($idUtilisateur)->fetchAll();

    //extrait uniquement la colonne concernat le statut du ticket et compte chaque valeur pour 
    // chaque type de statut.
    $etapes = array_count_values(array_column($tousMesTickets, 'etape'));

    $totalTickets = count($tousMesTickets); //compte le nombre total de ticket
    $totalEnCours = ($etapes['ouvert'] ?? 0) + ($etapes['encours'] ?? 0);
    $totalFermes  = $etapes['ferme'] ?? 0;

    require 'vue/mesTickets.php';
}

function afficherPageDetailTicket() {
    exigerConnexion('Utilisateur');

    $idTicket      = (int) ($_GET['id'] ?? 0);
    $idUtilisateur = $_SESSION['utilisateur']['idUtilisateur'];

    $ticket = ModeleTicket::obtenirTicketUtilisateur($idTicket, $idUtilisateur)->fetch();

    if ($ticket === false) {
        http_response_code(404);
        $msgErreur = 'Ticket introuvable.';
        require 'vue/erreur.php';
        exit;
    }

    $messages = ModeleEvenement::obtenirEvenementsUtilisateur($idTicket, $idUtilisateur)->fetchAll();

    require 'vue/detailTicket.php';
}



function afficherPageAccueilTechnicien()
{
    //seul le technicien peut acceder a ca page 
    if (!isset($_SESSION['utilisateur'])) {
    header('Location: index.php?action=afficherPageConnexion');
    exit;
}

if ($_SESSION['utilisateur']['role'] !== 'Technicien') {
    header('Location: index.php?action=afficherPageMesTickets');
    exit;
}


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


function afficherPageTousLesTickets()
{
    //seul le technicien peut acceder a ca page
    if (!isset($_SESSION['utilisateur'])) {
    header('Location: index.php?action=afficherPageConnexion');
    exit;
}

if ($_SESSION['utilisateur']['role'] !== 'Technicien') {
    header('Location: index.php?action=afficherPageMesTickets');
    exit;
}


    $etape = $_GET['etape'] ?? null;
    $recherche = $_GET['recherche'] ?? '';
//envoyer categorie en format int
   if (isset($_GET['categorie']) && $_GET['categorie'] != '') {
        $idCategorie = (int) $_GET['categorie'];
    }
    else {
        $idCategorie = null;
    }
    
    $categories = modeleTicket::obtenirToutesLesCategories()->fetchAll();

// envoyer priorite en format int
    if (isset($_GET['priorite']) && $_GET['priorite'] != '') {
        $idPriorites = (int) $_GET['priorite'];
    }
    else {
        $idPriorites = null;
    }

    $priorites = modeleTicket::obtenirToutesLesPriorites()->fetchAll();

// Tickets pour filtrer pour le tableau et autres choses
    $tickets = modeleTicket::obtenirTousLesTickets($etape, $idPriorites, $idCategorie, $recherche)->fetchAll();

//  tickets pour afficher sur les statistiques
    $ticketsStatistiques = modeleTicket::obtenirTousLesTickets()->fetchAll();
     

    require 'vue/toutLesTickets.php';
}

function afficherPageMiseAJour(){
    if (!isset($_SESSION['utilisateur'])) {
        // Rediriger vers la page de connexion si l'utilisateur n'est pas connecté
        header('Location: index.php?action=afficherPageConnexion');
        exit;
    }
    $idTicket = (int) ($_GET['id'] ?? 0);
    $idUtilisateur = $_SESSION['utilisateur']['idUtilisateur'];   // TEMPORAIRE : plus tard, la session

    $ticket = ModeleTicket::obtenirTicketUtilisateur($idTicket, $idUtilisateur)->fetch();

    if (!$ticket) {
        throw new Exception('404 : Ticket introuvable');
        exit;
    }

    require 'vue/MettreAjourTicket.php';
}

function afficherPageDetailTicketTechnicien()
{
    exigerConnexion('Technicien');
    $idTicket = (int) ($_GET['id'] ?? 0);
    $ticket = ModeleTicket::obtenirTicketTechnicien($idTicket)->fetch();
    if ($ticket === false) {
        http_response_code(404);
        $msgErreur = 'Ticket introuvable.';
        require 'vue/erreur.php';
        exit;
    }
    $evenements = ModeleEvenement::obtenirEvenementsTechnicien($idTicket)->fetchAll();
    $messages = [];
    $notes    = [];

    foreach ($evenements as $evenement) {
        if ($evenement['is_private'] == 0) {
            $messages[] = $evenement;
        } else {
            $notes[] = $evenement;
        }
    }

    //id du dernier evenement
    $dernierId = $evenements ? (int) end($evenements)['id_event'] : 0;
    require 'vue/detailTicketTechnicien.php';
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
function mettreAJourTicket()
{
    $idTicket    = (int) ($_POST['idTicket'] ?? 0);
    $titre       = trim($_POST['sujet'] ?? '');
    $description = trim($_POST['description'] ?? '');
    //$idCategorie = (int) ($_POST['categorie'] ?? 0);
    //$idPriorite  = (int) ($_POST['priorite'] ?? 0);

    $idUtilisateur = $_SESSION['utilisateur']['idUtilisateur']; 
    $reussi = ModeleTicket::mettreAJourTicket(
        $idTicket, $idUtilisateur , $titre, $description);

    if (!$reussi) {
        throw new Exception('Modification impossible : ticket introuvable ou fermé.');
    }

    header('Location: index.php?action=afficherPageMesTickets');
    exit;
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
        header('Location: index.php?action=afficherPageAccueilTechnicien');
    } else 
    {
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

function envoyerEvenement() {
    exigerConnexion();

    $estTechnicien = ($_SESSION['utilisateur']['role'] === 'Technicien');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        if ($estTechnicien) {
            header('Location: index.php?action=afficherPageTousLesTickets');
        } else {
            header('Location: index.php?action=afficherPageMesTickets');
        }
        exit;
    }

    $idTicket = (int) ($_POST['id_ticket'] ?? 0);
    $estPrive = $estTechnicien && ($_POST['prive'] ?? '0') === '1';

    if ($estPrive) {
        $message = trim($_POST['notePrivee'] ?? '');
    } else {
        $message = trim($_POST['reponse'] ?? '');
    }

    $message = mb_substr($message, 0, 2000);

    $idUtilisateur = $_SESSION['utilisateur']['idUtilisateur'];

    ModeleEvenement::ajouterEvenement($idTicket, $idUtilisateur, $message, $estPrive);

    if ($estTechnicien) {
        header('Location: index.php?action=afficherPageDetailTicketTechnicien&id=' . $idTicket);
    } else {
        header('Location: index.php?action=afficherPageDetailTicket&id=' . $idTicket);
    }
    exit;
}

function Evenemnet(){
    if (!isset($_SESSION['utilisateur'])) {
        http_response_code(401);
        exit;
    }

    $idTicket      = (int) ($_GET['id'] ?? 0);
    $apres         = (int) ($_GET['apres'] ?? 0);
    $type          = ($_GET['type'] ?? 'messages') === 'notes' ? 'notes' : 'messages';
    $role          = $_SESSION['utilisateur']['role'];
    $idUtilisateur = $_SESSION['utilisateur']['idUtilisateur'];

    if ($role === 'Technicien') {
        $evenements = ModeleEvenement::obtenirEvenementsTechnicien($idTicket, $apres)->fetchAll();
    } else {
        $evenements = ModeleEvenement::obtenirEvenementsUtilisateur($idTicket, $idUtilisateur, $apres)->fetchAll();
    }

    header('Content-Type: text/html; charset=utf-8');

    foreach ($evenements as $m) {
        $estPrive = isset($m['is_private']) && (int) $m['is_private'] === 1;

        if ($type === 'notes' && $estPrive) {
            $n = $m;
            require 'vue/messagePrive.php';
        }

        if ($type === 'messages' && !$estPrive) {
            require 'vue/messagePublic.php';
        }
    }

    exit;
}
?>

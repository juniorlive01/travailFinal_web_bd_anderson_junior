<?php
 require_once 'modele/modeleTicket.php';
 require_once 'modele/modeleUtilisateur.php';
 require_once 'modele/modeleEvenement.php';


function afficherPageNouveauTicket()
{
    exigerConnexion('Utilisateur');
    if (!isset($_SESSION['utilisateur'])) {
        header('Location: index.php?action=afficherPageConnexion');
        exit;
    }

    $categories = ModeleTicket::obtenirToutesLesCategories()->fetchAll();
    $priorites  = ModeleTicket::obtenirToutesLesPriorites()->fetchAll();

    require 'vue/nouveauTicket.php';
}

function ajouterTicket(){
    if (!isset($_SESSION['utilisateur'])) {
        header('Location: index.php?action=afficherPageConnexion');
        exit;
    }

    $idUtilisateur = $_SESSION['utilisateur']['idUtilisateur'];
    $titre = $_POST['sujet'];
    $description = $_POST['description'];
    $idCategorie = $_POST['categorie'];
    $idPriorite = $_POST['priorite'];

    $ticketAjouter = ModeleTicket::ajouterTicket($idUtilisateur, $titre, $description, $idCategorie, $idPriorite);
    if (!$ticketAjouter) {
        throw new Exception('Ajout impossible.');
    }

    // Si un fichier a été joint au ticket, on l'enregistre sur le serveur,
    // puis on le lie au ticket dans la table attachment (sans événement : id_event = null).
    if (
        isset($_FILES['pieceJointe']) &&
        $_FILES['pieceJointe']['error'] !== UPLOAD_ERR_NO_FILE
    ) {
        try {
            $fichier = ModeleFicher::enregistrerFichier($_FILES['pieceJointe']);
            $succes = ModeleFicher::ajouterPieceJointe(
                $fichier,
                (int) $ticketAjouter,
                $idUtilisateur,
                null
            );

            if (!$succes) {
                throw new Exception("Impossible d'enregistrer la pièce jointe.");
            }
        } catch (Exception $e) {
            $_SESSION['erreur'] = $e->getMessage();
        }
    }

    header('Location: index.php?action=afficherPageMesTickets');
    exit;

}


function afficherPageMesTickets()
{
    exigerConnexion('Utilisateur');
     // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur'])) {
        // Rediriger vers la page de connexion si l'utilisateur n'est pas connecté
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

    // Récupérer les pièces jointes de chaque message
    foreach ($messages as $i => $message) {
    $messages[$i]['piecesJointes'] =
        ModeleFicher::obtenirPiecesJointes((int) $message['id_event']);
}
    $piecesJointesTicket = ModeleFicher::obtenirPiecesJointesTicket($idTicket);

    require 'vue/detailTicket.php';
}



function afficherPageTousLesTickets()
{
     exigerConnexion('Technicien');
     if (!isset($_SESSION['utilisateur'])) {
        header('Location: index.php?action=afficherPageConnexion');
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
    exigerConnexion('Utilisateur');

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
$notes = [];

foreach ($evenements as $evenement) {

    // Récupérer les pièces jointes de l'événement
    $evenement['piecesJointes'] =
        ModeleFicher::obtenirPiecesJointes((int) $evenement['id_event']);

    if ((int) $evenement['is_private'] === 0) {
        $messages[] = $evenement;
    } else {
        $notes[] = $evenement;
    }
}


    //id du dernier evenement
    $dernierId = $evenements ? (int) end($evenements)['id_event'] : 0;

    $piecesJointesTicket = ModeleFicher::obtenirPiecesJointesTicket($idTicket);
    require 'vue/detailTicketTechnicien.php';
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

function changerStatut() {
    exigerConnexion('Technicien');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?action=afficherPageTousLesTickets');
        exit;
    }

    $idTicket     = (int) ($_GET['id'] ?? 0);
    $statut       = $_POST['statut'] ?? '';
    $idTechnicien = $_SESSION['utilisateur']['idUtilisateur'];

    ModeleTicket::changerStatutTicket($idTicket, $idTechnicien, $statut);

    header("Location: index.php?action=afficherPageDetailTicketTechnicien&id=$idTicket");
    exit;
}

?>

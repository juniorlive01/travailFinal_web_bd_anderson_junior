
<?php
 require_once 'modele/modeleTicket.php';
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
    require 'vue/nouveauTicket.php';
}


function afficherPageMesTickets()
{
    $mesTickets = ModeleTicket::obtenirTicketsUtilisateur(ID_UTILISATEUR_TEST)->fetchAll();
    require 'vue/mesTickets.php';
}

function afficherPagedetailTickets()
{
    require 'vue/detailTicket.php';
}



function afficherPageAccueilTechnicien()
{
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
    $idTicket = (int) ($_GET['id'] ?? 0);
    $idUtilisateur = ID_UTILISATEUR_TEST;   // TEMPORAIRE : plus tard, la session

    $ticket = ModeleTicket::obtenirTicketUtilisateur($idTicket, $idUtilisateur)->fetch();

    if (!$ticket) {
        throw new Exception('404 : Ticket introuvable');
        exit;
    }

    require 'vue/MettreAjourTicket.php';
}

function afficherPageDetailTicketTechnicien()
{
    require 'vue/detailTicketTechnicien.php';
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

    $reussi = ModeleTicket::mettreAJourTicket(
        $idTicket, ID_UTILISATEUR_TEST, $titre, $description);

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

    if (!empty($erreurs)) {
        require 'vue/connexion.php';
        return;
    }

    // La vérification des identifiants sera faite avec la base de données.
    $msgErreurConnexion = ' vérification php correct, verification des identifiants a faire';

    require 'vue/connexion.php';
}


?>

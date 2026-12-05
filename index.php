<?php
session_start();

//le navigateur ne conserve pas les pages, il demande au serveur avant chaque 
//reutilisation de page,pour eviter que un autre utilisateur fasse un retour en arriere 
//pour acceder a la page d'un utilisateur qui vient de se deconnecter.
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

require 'controleur/controleurTicket.php';
require 'controleur/controleurUtilisateur.php';
require 'controleur/controleurFichier.php';
require 'controleur/controleurEvenement.php';

try{
    if(!isset($_GET['action'])){

        afficherPageConnexion();

        return;
    }

    switch($_GET['action']){
        case 'afficherPageConnexion':
            afficherPageConnexion();
            break;

        case 'afficherPageInscription':
            afficherPageInscription();
            break;
        
        case 'inscrire':
            validationInscription();
            break;

        case 'connecter':
            Connecter();
            break;

        case 'afficherPageAccueilEmploye':
            afficherPageAccueilEmploye();
            break;

        
        case 'afficherPageNouveauTicket':
            afficherPageNouveauTicket();
            break;


        case 'afficherPageMesTickets':
            afficherPageMesTickets();
            break;

        case 'afficherPageDetailTicket':
            afficherPageDetailTicket();
            break;

        case 'afficherPageAccueilTechnicien':
            afficherPageAccueilTechnicien();
            break;

        case 'afficherPageTousLesTickets':
            afficherPageTousLesTickets();
            break;

        case 'afficherPageDetailTicketTechnicien':
            afficherPageDetailTicketTechnicien();
            break;
        case 'afficherPageMiseAJour' :
            afficherPageMiseAJour();
            break;
        case 'mettreAJourTicket':
            mettreAJourTicket();
            break;
        case 'deconnecter':
            deconnecter();
            break;
        case 'envoyerEvenement':
            envoyerEvenement();
            break;
        case 'evenement':
            Evenemnet();
            break;
        case 'changerStatut':
            changerStatut();
            break;
        case 'ajouterNouveauTicket':
            ajouterTicket();
            break;
        case 'telechargerPieceJointe':
            telechargerPieceJointe();
            break;

        default:
            throw new Exception('404 : Action non supportée');

    }
}
catch(Exception $ex){

$msgErreur = $ex->getMessage();

require 'vue/erreur.php';
}

?>

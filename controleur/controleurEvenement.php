<?php 
 require_once 'modele/modeleTicket.php';
 require_once 'modele/modeleUtilisateur.php';
 require_once 'modele/modeleEvenement.php';
 require_once 'modele/modeleFicher.php';

function envoyerEvenement() {

    exigerConnexion();

    $estTechnicien = ($_SESSION['utilisateur']['role'] === 'Technicien');

    // Vérifier la méthode d'envoi
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?action=afficherPageMesTickets');
        exit;
    }

    $idTicket = (int) ($_GET['id_ticket'] ?? 0);
    $estPrive = false;
    if ($estTechnicien) {
        $valeurPrive = $_GET['prive'] ?? '0';

        if ($valeurPrive === '1') {
            $estPrive = true;
        }
    }

    $idUtilisateur = $_SESSION['utilisateur']['idUtilisateur'];

    // Récupérer le message
    if ($estPrive) {
        $message = trim($_POST['notePrivee'] ?? '');
    } else {
        $message = trim($_POST['reponse'] ?? '');
    }

    $message = mb_substr($message, 0, 2000);

    if ($idTicket <= 0 || $message === '') {
        $_SESSION['erreur'] = "Le message ou le ticket est invalide.";
        header('Location: index.php?action=afficherPageMesTickets');
        exit;
    }

    try {

        // Enregistrer le message
        $idEvenement = ModeleEvenement::ajouterEvenement(
            $idTicket,
            $idUtilisateur,
            $message,
            $estPrive
        );

        if ($idEvenement === 0) {
            throw new Exception("Impossible d'enregistrer le message.");
        }

        // Vérifier si un fichier a été envoyé
        if (
            isset($_FILES['pieceJointe']) &&
            $_FILES['pieceJointe']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            // Enregistrer physiquement le fichier
            $fichier = ModeleFicher::enregistrerFichier(
                $_FILES['pieceJointe']
            );

            // Enregistrer les informations dans la base de données
            $succes = ModeleFicher::ajouterPieceJointe(
                $fichier,
                $idTicket,
                $idUtilisateur,
                $idEvenement
            );

            if (!$succes) {
                throw new Exception("Impossible d'enregistrer la pièce jointe.");
            }
        }

    } catch (Exception $e) {

        $_SESSION['erreur'] = $e->getMessage();

    }

    // Rediriger vers le bon espace
    if ($estTechnicien) {
        header("Location: index.php?action=afficherPageDetailTicketTechnicien&id=$idTicket");
    } else {
        header("Location: index.php?action=afficherPageDetailTicket&id=$idTicket");
    }

    exit;
}
    // exigerConnexion();

    // $estTechnicien = ($_SESSION['utilisateur']['role'] === 'Technicien');

    // if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    //     if ($estTechnicien) {
    //         header('Location: index.php?action=afficherPageTousLesTickets');
    //     } else {
    //         header('Location: index.php?action=afficherPageMesTickets');
    //     }
    //     exit;
    // }

    // $idTicket = (int) ($_GET['id_ticket'] ?? 0);
    // $estPrive = $estTechnicien && ($_GET['prive'] ?? '0') === '1';

    // if ($estPrive) {
    //     $message = trim($_POST['notePrivee'] ?? '');
    // } else {
    //     $message = trim($_POST['reponse'] ?? '');
    // }

    // $message = mb_substr($message, 0, 2000);

    // $idUtilisateur = $_SESSION['utilisateur']['idUtilisateur'];

    // ModeleEvenement::ajouterEvenement($idTicket, $idUtilisateur, $message, $estPrive);

    // if ($estTechnicien) {
    //     header('Location: index.php?action=afficherPageDetailTicketTechnicien&id=' . $idTicket);
    // } else {
    //     header('Location: index.php?action=afficherPageDetailTicket&id=' . $idTicket);
    // }
    // exit;


function Evenemnet(){
    if (!isset($_SESSION['utilisateur'])) {
        http_response_code(401);
        exit;
    }

    $idTicket      = (int) ($_GET['id'] ?? 0);
    $apres         = (int) ($_GET['apres'] ?? 0);
    $role          = $_SESSION['utilisateur']['role'];
    $idUtilisateur = $_SESSION['utilisateur']['idUtilisateur'];
    $typeDemande = 'messages';

    if (isset($_GET['type'])) {
        $typeDemande = $_GET['type'];
    }
    if ($typeDemande === 'notes') {
        $type = 'notes';
    } else {
        $type = 'messages';
    }

    if ($role === 'Technicien') {
        $evenements = ModeleEvenement::obtenirEvenementsTechnicien($idTicket, $apres)->fetchAll();
    } else {
        $evenements = ModeleEvenement::obtenirEvenementsUtilisateur($idTicket, $idUtilisateur, $apres)->fetchAll();
    }

    header('Content-Type: text/html; charset=utf-8');

    foreach ($evenements as $m) {
        $estPrive = false;
        if (isset($m['is_private'])) {
            if ((int) $m['is_private'] === 1) {
                $estPrive = true;
            }
        }

        // Récupérer les pièces jointes de cet événement
        $piecesJointes = ModeleFicher::obtenirPiecesJointes(
            (int) $m['id_event']
        );

        if ($type === 'notes' && $estPrive && $role === 'Technicien') {
            $n = $m;
            require 'vue/messagePrive.php';
        }

        if ($type === 'messages' && !$estPrive) {
            require 'vue/messagePublic.php';
        }
    }
    exit;
}



function telechargerPieceJointe()
{
    exigerConnexion();

    $idAttachment = (int) ($_GET['id'] ?? 0);

    if ($idAttachment <= 0) {
        http_response_code(400);
        exit('Identifiant invalide.');
    }

    $fichier = ModeleFicher::obtenirPieceJointePourTelechargement($idAttachment);

    if (!$fichier) {
        http_response_code(404);
        exit('Fichier introuvable.');
    }

    $estTechnicien = $_SESSION['utilisateur']['role'] === 'Technicien';
    $idUtilisateur = (int) $_SESSION['utilisateur']['idUtilisateur'];

    // Vérifier les autorisations
    if (!$estTechnicien && (int) $fichier['id_proprietaire'] !== $idUtilisateur) {
        http_response_code(403);
        exit('Accès refusé.');
    }

    // Une note privée est réservée aux techniciens
    if (!$estTechnicien && (int) $fichier['is_private'] === 1) {
        http_response_code(403);
        exit('Accès refusé.');
    }

    // Construire le chemin physique du fichier
    $chemin = dirname(__DIR__) . '/uploads/pieces_jointes/' . basename($fichier['file_path']);

    if (!is_file($chemin)) {
        http_response_code(404);
        exit('Fichier absent du serveur.');
    }

    // Envoyer le fichier au navigateur
    header('Content-Type: application/octet-stream');
    header('Content-Length: ' . filesize($chemin));
    header('Content-Disposition: attachment; filename="' .
        rawurlencode($fichier['file_name']) . '"');
    header('X-Content-Type-Options: nosniff');

    readfile($chemin);
    exit;
}
 ?>
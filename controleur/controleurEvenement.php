<?php 
 require_once 'modele/modeleTicket.php';
 require_once 'modele/modeleUtilisateur.php';
 require_once 'modele/modeleEvenement.php';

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

    $idTicket = (int) ($_GET['id_ticket'] ?? 0);
    $estPrive = false;
    if ($estTechnicien) {
        $valeurPrive = $_GET['prive'] ?? '0';

        if ($valeurPrive === '1') {
            $estPrive = true;
        }
    }

    if ($estPrive) {
        $message = trim($_POST['notePrivee'] ?? '');
    } else {
        $message = trim($_POST['reponse'] ?? '');
    }

    $message = mb_substr($message, 0, 2000);

    $idUtilisateur = $_SESSION['utilisateur']['idUtilisateur'];

    ModeleEvenement::ajouterEvenement($idTicket, $idUtilisateur, $message, $estPrive);

    if ($estTechnicien) {
        header("Location: index.php?action=afficherPageDetailTicketTechnicien&id=$idTicket");
    } else {
        header("Location: index.php?action=afficherPageDetailTicket&id=$idTicket");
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
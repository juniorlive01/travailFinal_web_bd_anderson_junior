<?php 
 require_once 'modele/modeleTicket.php';
 require_once 'modele/modeleUtilisateur.php';
 require_once 'modele/modeleEvenement.php';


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
    $estPrive = $estTechnicien && ($_GET['prive'] ?? '0') === '1';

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
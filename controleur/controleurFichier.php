
<?php

require_once 'modele/modeleFicher.php';

function telechargerPieceJointe()
{
    exigerConnexion();

    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        http_response_code(400);
        exit('Identifiant invalide.');
    }

    $idAttachment = (int) $_GET['id'];
    $fichier = ModeleFicher::obtenirPieceJointePourTelechargement($idAttachment);

    if (!$fichier)
         {
        http_response_code(404);
        exit('Fichier itrouvable');
        }

    $estTechnicien = $_SESSION['utilisateur']['role'] === 'Technicien';
    $idUtilisateur = (int) $_SESSION['utilisateur']['idUtilisateur'];

    // pour Vérifier les autorisations
    if (!$estTechnicien && (int) $fichier['id_proprietaire'] !== $idUtilisateur) {
        http_response_code(403);
        exit('Accès refusé.');
    }

    // pour que Une note privée soit juste réservé aux techniciens
    if (!$estTechnicien && (int) $fichier['is_private'] === 1) {
        http_response_code(403);
        exit('Accès refusé.');
    }

    //le chemin sécurisé du fichier téléversé//(_DIR_cest pour le ficher parent ne supprime pas)
    $chemin = dirname(__DIR__) . '/uploads/pieces_jointes/' . basename($fichier['file_path']);
    if (!is_file($chemin)) {
        http_response_code(404);
        exit('Fichier absent du serveur.');
    }

    // Envoyer le fichier au navigateur
    header('Content-Type: application/octet-stream');
    header('Content-Length: ' . filesize($chemin));
    header('Content-Disposition: attachment; filename="' . rawurlencode($fichier['file_name']) . '"');
    header('X-Content-Type-Options: nosniff');

    readfile($chemin);
    exit;
}

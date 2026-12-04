<?php

require_once 'modele/modeleFicher.php';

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

    if (!$estTechnicien && (int) $fichier['id_proprietaire'] !== $idUtilisateur) {
        http_response_code(403);
        exit('Accès refusé.');
    }

    if (!$estTechnicien && (int) $fichier['is_private'] === 1) {
        http_response_code(403);
        exit('Accès refusé.');
    }

    $chemin = dirname(__DIR__) . '/uploads/pieces_jointes/' . basename($fichier['file_path']);

    if (!is_file($chemin)) {
        http_response_code(404);
        exit('Fichier absent du serveur.');
    }

    header('Content-Type: application/octet-stream');
    header('Content-Length: ' . filesize($chemin));
    header('Content-Disposition: attachment; filename="' .
        rawurlencode($fichier['file_name']) . '"');
    header('X-Content-Type-Options: nosniff');

    readfile($chemin);
    exit;
}

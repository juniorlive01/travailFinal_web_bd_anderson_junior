<?php

require_once 'bd.php';

class ModeleFicher
{
    public static function enregistrerFichier(array $fichier): array
    {
        // Vérifier si un fichier a été envoyé
        if ($fichier['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Erreur lors de l'envoi du fichier.");
        }

        // Vérifier la taille maximale (5 Mo)
        if ($fichier['size'] > 5 * 1024 * 1024) {
            throw new Exception("Le fichier dépasse la taille maximale de 5 Mo.");
        }

        // Vérifier le type MIME du fichier
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $typeMime = $finfo->file($fichier['tmp_name']);

        $typesAutorises = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'application/pdf' => 'pdf',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx'
        ];

        if (!isset($typesAutorises[$typeMime])) {
            throw new Exception("Type de fichier non autorisé.");
        }

        // Créer un nom de fichier unique
        $nomFichier = bin2hex(random_bytes(16)) . '.' . $typesAutorises[$typeMime];

        // Créer le dossier de stockage
        $dossier = dirname(__DIR__) . '/uploads/pieces_jointes/';

        if (!is_dir($dossier)) {
            mkdir($dossier, 0750, true);
        }

        // Déplacer le fichier vers le dossier sécurisé
        $chemin = $dossier . $nomFichier;

        if (!move_uploaded_file($fichier['tmp_name'], $chemin)) {
            throw new Exception("Impossible d'enregistrer le fichier.");
        }

        return [
            'nom' => basename($fichier['name']),
            'chemin' => $nomFichier,
            'taille' => $fichier['size'],
            'mime' => $typeMime
        ];
    }

//verifie si le type MIME du ficher correspond a un type deja dans la table mime_type
/*la table MIME
+--------------+-------------------------------------------------------------------------+
| id_mime_type | type_name                                                               |
+--------------+-------------------------------------------------------------------------+
|            3 | application/pdf                                                         |
|            6 | application/vnd.openxmlformats-officedocument.wordprocessingml.document |
|            5 | application/zip                                                         |
|            1 | image/jpeg                                                              |
|            2 | image/png                                                               |
|            4 | text/plain                                                              |
+--------------+-------------------------------------------------------------------------+
6 rows in set (0.008 sec)

MariaDB [ticket_manager]> */
  public static function ajouterPieceJointe(
        array $fichier,
        int $idTicket,
        int $idUtilisateur,
        ?int $idEvenement
    ): bool {
        $connexion = BD::ObtenirConnexion();

        $req = $connexion->prepare(
            "INSERT INTO attachment
            (file_name, size_bytes, file_path, id_event, id_ticket, id_user, id_mime_type)
            SELECT
                :nom,
                :taille,
                :chemin,
                :idEvenement,
                :idTicket,
                :idUtilisateur,
                id_mime_type
            FROM mime_type
            WHERE type_name = :mime"
        );

        $req->bindValue(':nom', $fichier['nom']);
        $req->bindValue(':taille', $fichier['taille'], PDO::PARAM_INT);
        $req->bindValue(':chemin', $fichier['chemin']);

        if ($idEvenement === null) {
            $req->bindValue(':idEvenement', null, PDO::PARAM_NULL);
        } else {
            $req->bindValue(':idEvenement', $idEvenement, PDO::PARAM_INT);
        }

        $req->bindValue(':idTicket', $idTicket, PDO::PARAM_INT);
        $req->bindValue(':idUtilisateur', $idUtilisateur, PDO::PARAM_INT);
        $req->bindValue(':mime', $fichier['mime']);

        $req->execute();

        return $req->rowCount() === 1;
    }

    public static function obtenirPiecesJointes(int $idEvenement)
    {
        $connexion = BD::ObtenirConnexion();

        $req = $connexion->prepare(
            "SELECT id_attachment, file_name, size_bytes, file_path
            FROM attachment
            WHERE id_event = :idEvenement"
        );

        $req->bindParam(':idEvenement', $idEvenement, PDO::PARAM_INT);
        $req->execute();

        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenirPieceJointePourTelechargement(int $idAttachment)
    {
        $connexion = BD::ObtenirConnexion();

        $req = $connexion->prepare(
            "SELECT
                a.id_attachment,
                a.file_name,
                a.file_path,
                a.size_bytes,
                a.id_ticket,
                a.id_event,
                e.is_private,
                t.id_user AS id_proprietaire
            FROM attachment a
            JOIN ticket t ON t.id_ticket = a.id_ticket
            LEFT JOIN event e ON e.id_event = a.id_event
            WHERE a.id_attachment = :idAttachment"
        );

        $req->bindParam(':idAttachment', $idAttachment, PDO::PARAM_INT);
        $req->execute();

        return $req->fetch(PDO::FETCH_ASSOC);
    }

     public static function obtenirPiecesJointesTicket(int $idTicket)
    {
        $connexion = BD::ObtenirConnexion();

        $req = $connexion->prepare(
            "SELECT id_attachment, file_name, size_bytes, file_path
            FROM attachment
            WHERE id_ticket = :idTicket AND id_event IS NULL"
        );

        $req->bindParam(':idTicket', $idTicket, PDO::PARAM_INT);
        $req->execute();

        return $req->fetchAll(PDO::FETCH_ASSOC);
    }
}
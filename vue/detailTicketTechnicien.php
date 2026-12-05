
<?php
/** @var array $tickets */
assert(isset($ticket), 'La variable $tickets doit être définie.');
assert(is_array($ticket), 'La variable $tickets doit être un tableau.');
assert(isset($messages));
assert(is_array($messages));
assert(isset($dernierId));
assert(is_int($dernierId));
assert(isset($notes));
assert(is_array($notes));
$titreOnglet = 'Gestion du ticket';
$afficherMenu = true;
$espaceTechnicien = true;

ob_start();
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <a href="index.php?action=afficherPageTousLesTickets"
               class="text-decoration-none text-secondary small">
                <i class="bi bi-arrow-left me-2"></i>Retour aux tickets
            </a>

            <h2 class="fw-bold mt-3 mb-1">Problème de connexion Wi-Fi</h2>
            <p class="text-secondary mb-0">
                <strong>Ticket #TK-<?php echo (int) $ticket['id_ticket'] ?></strong>
                <strong>soumis par : <?php echo htmlspecialchars($ticket['first_name'] . ' ' . $ticket['last_name']) ?></strong>
            </p>
        </div>

        <span class="badge rounded-pill text-bg-warning px-3 py-2">
            En cours
        </span>
    </div>

    <div class="row g-4">
        <!-- Conversation publique -->
        <div class="col-lg-8">
            <div class="ticket-conversation mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Conversation avec le client</h5>
                    <span class="text-secondary small">2 messages</span>
                </div>
                <!-- changer les variables $m et $n vue quon veut savoir si les tableau sont vides -->
                <div id="conversation" data-id-ticket="<?php echo (int) $ticket['id_ticket'] ?>">

                    <?php if (empty($messages)): ?>
                        <p class="text-secondary">Aucun message pour le moment.</p>
                    <?php endif; ?>

                    <?php foreach ($messages as $m): ?>
                        <?php $piecesJointes = $m['piecesJointes'] ?? []; ?>
                        <?php require 'vue/messagePublic.php'; ?>
                    <?php endforeach; ?>

                </div>

                <hr class="my-4">

                <!-- Réponse publique -->
                <form action="index.php?action=envoyerEvenement&id_ticket=<?php echo (int) $ticket['id_ticket'] ?>&prive=0" method="post" class="needs-validation" novalidate enctype="multipart/form-data">
                    <input type="hidden" name="id_ticket" value="<?php echo (int) $ticket['id_ticket'] ?>">
                    <input type="hidden" name="prive" value="0">

                    <label for="reponse" class="form-label fw-semibold">
                        Répondre au client
                    </label>

                    <textarea class="form-control mb-3"
                              id="reponse"
                              name="reponse"
                              rows="4"
                              maxlength="2000"
                              placeholder="Écrivez votre réponse..."
                              required></textarea>
                    <div class="mb-4">
                        <label for="pieceJointe" class="form-label fw-semibold">
                            Pièce jointe <span class="text-secondary fw-normal">(facultatif)</span>
                        </label>

                        <input type="file" class="form-control"  id="pieceJointe" name="pieceJointe" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">

                        <div class="form-text">
                            Formats acceptés : JPG, PNG, PDF et DOCX.
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-send me-2"></i>Envoyer la réponse
                        </button>
                    </div>
                </form>
            </div>

            <!-- Notes privées -->
            <div class="private-notes-card">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-lock-fill text-warning fs-5"></i>
                    <h5 class="fw-bold mb-0">Notes privées</h5>
                    <span class="badge text-bg-warning">Équipe TI seulement</span>
                </div>

                <p class="text-secondary small">
                    Ces notes sont visibles uniquement par les techniciens.
                    L'employé ne peut pas les consulter.
                </p>

                <div id="notes-privees">
                    <?php if (empty($notes)): ?>
                        <p class="text-secondary small">Aucune note privée.</p>
                    <?php endif; ?>

                    <?php foreach ($notes as $n): ?>
                        <?php $piecesJointes = $n['piecesJointes'] ?? []; ?>
                        <?php require 'vue/messagePrive.php'; ?>
                    <?php endforeach; ?>
                </div>

                <form action="index.php?action=envoyerEvenement&id_ticket=<?php echo (int) $ticket['id_ticket'] ?>&prive=1" method="post" class="needs-validation" novalidate enctype="multipart/form-data">
                    <input type="hidden" name="id_ticket" value="<?php echo (int) $ticket['id_ticket'] ?>">
                    <input type="hidden" name="prive" value="1">

                    <label for="notePrivee" class="form-label fw-semibold">
                        Ajouter une note privée
                    </label>

                    <textarea class="form-control mb-3"
                              id="notePrivee"
                              name="notePrivee"
                              rows="3"
                              maxlength="2000"
                              placeholder="Laissez une note pour l'équipe TI..."
                              required></textarea>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-outline-primary px-4">
                            <i class="bi bi-lock me-2"></i>Ajouter la note
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Gestion du ticket -->
        <div class="col-lg-4">
            <div class="ticket-details-card mb-4">
                <h5 class="fw-bold mb-4">Gestion du ticket</h5>

                <form action="index.php?action=changerStatut&id=<?php echo (int) $ticket['id_ticket'] ?>" method="post">
                    <label for="statut" class="form-label fw-semibold">
                        Modifier le statut
                    </label>

                    <?php $statuts = ['Nouveau', 'Assigné', 'En cours', 'En attente', 'Résolu', 'Annulé']; ?>

                    <select class="form-select mb-3" id="statut" name="statut" required>

                        <?php foreach ($statuts as $s): ?>
                            <option value="<?php echo $s ?>" <?php echo $ticket['statut_detail'] === $s ? 'selected' : '' ?>>
                                <?php echo $s ?>
                            </option>
                        <?php endforeach; ?>

                    </select>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-arrow-repeat me-2"></i>
                        Mettre à jour le statut
                    </button>
                </form>

                <hr class="my-4">

                <h6 class="fw-bold mb-3">Informations</h6>

                <div class="detail-row">
                    <span>Référence</span>
                    <strong>#TK-<?php echo (int) $ticket['id_ticket'] ?></strong>
                </div>

                <div class="detail-row">
                    <span>Employé</span>
                    <strong><?php echo htmlspecialchars($ticket['first_name'] . ' ' . $ticket['last_name']) ?></strong>
                </div>

                <div class="detail-row">
                    <span>Catégorie</span>
                    <strong><?php echo htmlspecialchars($ticket['category_name']) ?></strong>
                </div>

                <div class="detail-row">
                    <span>Priorité</span>
                    <strong><?php echo htmlspecialchars($ticket['priorite']) ?></strong>
                </div>

                <div class="detail-row">
                    <span>Date de création</span>
                    <strong><?php echo date('d/m/Y H:i', strtotime($ticket['creation_date'])) ?></strong>
                </div>
                <?php if (!empty($piecesJointesTicket)): ?>
                    <h6 class="fw-bold mb-3 mt-4">Pièces jointes</h6>
                    <?php foreach ($piecesJointesTicket as $fichier): ?>
                        <div class="small mb-2">
                            <i class="bi bi-paperclip me-1"></i>
                            <?php echo htmlspecialchars($fichier['file_name']) ?>
                            <a href="index.php?action=telechargerPieceJointe&id=<?php echo (int) $fichier['id_attachment'] ?>"
                               class="text-decoration-none ms-2">
                                Télécharger
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script src="public/js/messagerie.js"></script>

<?php
$contenu = ob_get_clean();

require 'vue/gabarit.php';
?>

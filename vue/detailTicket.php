<?php
assert(isset($ticket));
assert(is_array($ticket));
assert(isset($messages));
assert(is_array($messages));

$titreOnglet  = 'Détail du ticket';
$afficherMenu = true;

$styleEtape = [
    'ouvert'  => ['bg-primary-subtle text-primary-emphasis', 'Ouvert'],
    'encours' => ['bg-warning-subtle text-warning-emphasis', 'En cours'],
    'ferme'   => ['bg-success-subtle text-success-emphasis', 'Fermé'],
];
[$classeEtape, $texteEtape] = $styleEtape[$ticket['etape']];

$stylePriorite = [
    'Urgente' => 'priority-urgent',
    'Élevée'  => 'priority-high',
    'Normale' => 'priority-normal',
    'Faible'  => 'priority-low',
];
$classePriorite = $stylePriorite[$ticket['priorite']] ?? 'priority-normal';

ob_start();
?>

<div class="container py-5">
    <a href="index.php?action=afficherPageMesTickets"
       class="text-decoration-none text-secondary small">
        <i class="bi bi-arrow-left me-2"></i>Retour à mes tickets
    </a>

    <!-- Informations du ticket -->
    <div class="ticket-details-card my-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h4 class="fw-bold mb-0"><?php echo htmlspecialchars($ticket['title']) ?></h4>
            <span class="badge <?php echo $classeEtape ?> px-3 py-2"><?php echo $texteEtape ?></span>
        </div>

        <p class="text-secondary"><?php echo nl2br(htmlspecialchars($ticket['description'])) ?></p>
            <?php if (!empty($piecesJointesTicket)): ?>
            <div class="mb-3">
                <strong class="small d-block mb-1">Pièces jointes</strong>
                <?php foreach ($piecesJointesTicket as $fichier): ?>
                    <div class="small mb-1">
                        <i class="bi bi-paperclip me-1"></i>
                        <?php echo htmlspecialchars($fichier['file_name']) ?>
                        <a href="index.php?action=telechargerPieceJointe&id=<?php echo (int) $fichier['id_attachment'] ?>"
                           class="text-decoration-none ms-2">
                            Télécharger
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
            <div class="row g-3">
            <div class="col-6 col-md-3">
                <small class="text-secondary d-block">Référence</small>
                <strong>#TK-<?php echo (int) $ticket['id_ticket'] ?></strong>
            </div>
            <div class="col-6 col-md-3">
                <small class="text-secondary d-block">Catégorie</small>
                <strong><?php echo htmlspecialchars($ticket['category_name']) ?></strong>
            </div>
            <div class="col-6 col-md-3">
                <small class="text-secondary d-block">Priorité</small>
                <span class="<?php echo $classePriorite ?>"><?php echo htmlspecialchars($ticket['priorite']) ?></span>
            </div>
            <div class="col-6 col-md-3">
                <small class="text-secondary d-block">Date de création</small>
                <strong><?php echo date('d/m/Y', strtotime($ticket['creation_date'])) ?></strong>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Conversation (à gauche) -->
        <div class="col-lg-8">
            <div class="ticket-conversation">
                <h5 class="fw-bold mb-4">Conversation</h5>

                <div id="conversation" data-id-ticket="<?php echo (int) $ticket['id_ticket'] ?>">
                    <?php if (empty($messages)): ?>
                        <p class="text-secondary">Aucun message pour le moment.</p>
                    <?php endif; ?>

                    <?php foreach ($messages as $m): ?>
                        <?php $piecesJointes = $m['piecesJointes'] ?? []; ?>
                        <?php require 'vue/messagePublic.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Répondre (à droite) -->
        <div class="col-lg-4">
            <div class="ticket-details-card">
                <h5 class="fw-bold mb-3">Envoyer un message</h5>

                <form action="index.php?action=envoyerEvenement&id_ticket=<?php echo (int) $ticket['id_ticket'] ?>&prive=0" method="post"
                      class="needs-validation" novalidate enctype="multipart/form-data">

                    <textarea class="form-control mb-3"
                              name="reponse"
                              rows="5"
                              maxlength="2000"
                              placeholder="Écrivez votre message..."
                              required></textarea>

                    <label for="pieceJointe" class="form-label fw-semibold">
                        Pièce jointe <span class="text-secondary fw-normal">(facultatif)</span>
                    </label>
                    <input type="file" class="form-control mb-3" id="pieceJointe" name="pieceJointe"
                           accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-send me-2"></i>Envoyer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="public/js/messagerie.js"></script>

<?php
$contenu = ob_get_clean();

require 'vue/gabarit.php';
?>
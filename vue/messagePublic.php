<?php
/** @var array $m */
assert(isset($m));
assert(is_array($m));

$estTech = (int) $m['est_technicien'] === 1;

$initiales = mb_strtoupper(
    mb_substr($m['first_name'], 0, 1) .
    mb_substr($m['last_name'], 0, 1)
);
?>

<div class="d-flex gap-3 mb-4" data-id="<?= (int) $m['id_event'] ?>">

    <div class="message-avatar <?= $estTech ? 'technician-avatar' : 'employee-avatar' ?>">
        <?= htmlspecialchars($initiales) ?>
    </div>

    <div>
        <div class="small mb-1">
            <strong>
                <?= htmlspecialchars($m['first_name'] . ' ' . $m['last_name']) ?>
            </strong>

            <span class="text-secondary ms-2">
                <?= date('d/m/Y H:i', strtotime($m['date_creation'])) ?>
            </span>
        </div>

        <div class="message-bubble <?= $estTech ? 'technician-bubble' : '' ?>">
            <?= nl2br(htmlspecialchars($m['message'])) ?>
        </div>

        <!-- Pièces jointes -->
        <?php if (!empty($piecesJointes)): ?>

            <div class="mt-2">

                <?php foreach ($piecesJointes as $fichier): ?>

                    <div class="small mb-2">
                        <i class="bi bi-paperclip me-1"></i>

                        <?= htmlspecialchars($fichier['file_name']) ?>

                        <span class="text-secondary">
                            (<?= round($fichier['size_bytes'] / 1024, 1) ?> Ko)
                        </span>

                        <a href="index.php?action=telechargerPieceJointe&id=<?= (int) $fichier['id_attachment'] ?>"
                           class="text-decoration-none ms-2">
                            Télécharger
                        </a>
                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>
</div>
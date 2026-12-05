<?php
/** @var array $n */
assert(isset($n));
assert(is_array($n));
?>

<div class="private-note mb-3" data-id="<?php echo (int) $n['id_event'] ?>">
    <div class="d-flex justify-content-between flex-wrap gap-2">
        <strong>
            <?php echo htmlspecialchars($n['first_name'] . ' ' . $n['last_name']) ?>
        </strong>

        <small class="text-secondary">
            <?php echo date('d/m/Y H:i', strtotime($n['date_creation'])) ?>
        </small>
    </div>

    <p class="mb-0 mt-2">
        <?php echo nl2br(htmlspecialchars($n['message'])) ?>
    </p>

    <!-- Pièces jointes privées -->
    <?php if (!empty($piecesJointes)): ?>
        <div class="mt-2">

            <?php foreach ($piecesJointes as $fichier): ?>
                <div class="small mb-2">
                    <i class="bi bi-paperclip me-1"></i>

                    <?php echo htmlspecialchars($fichier['file_name']) ?>

                    <span class="text-secondary">
                        (<?php echo round($fichier['size_bytes'] / 1024, 1) ?> Ko)
                    </span>

                    <a href="index.php?action=telechargerPieceJointe&id=<?php echo (int) $fichier['id_attachment'] ?>"
                       class="text-decoration-none ms-2">
                        Télécharger
                    </a>
                </div>
            <?php endforeach; ?>
            
        </div>
    <?php endif; ?>
</div>
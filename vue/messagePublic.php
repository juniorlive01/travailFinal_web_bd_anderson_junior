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

<div class="d-flex gap-3 mb-4" data-id="<?php echo (int) $m['id_event'] ?>">
    <div class="message-avatar <?php echo $estTech ? 'technician-avatar' : 'employee-avatar' ?>">
        <?php echo htmlspecialchars($initiales) ?>
    </div>

    <div>
        <div class="small mb-1">
            <strong>
                <?php echo htmlspecialchars($m['first_name'] . ' ' . $m['last_name']) ?>
            </strong>

            <span class="text-secondary ms-2">
                <?php echo date('d/m/Y H:i', strtotime($m['date_creation'])) ?>
            </span>
        </div>

        <div class="message-bubble <?php echo $estTech ? 'technician-bubble' : '' ?>">
            <?php echo nl2br(htmlspecialchars($m['message'])) ?>
        </div>

        <!-- Pièces jointes -->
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
</div>
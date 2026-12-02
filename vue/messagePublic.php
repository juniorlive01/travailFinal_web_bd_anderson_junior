<?php
/** @var array $m */
assert(isset($m), 'La variable $m doit être définie.');
assert(is_array($m), 'La variable $m doit être un tableau.');

    $estTech  = (int) $m['est_technicien'] === 1;
    $initiales = mb_strtoupper(mb_substr($m['first_name'], 0, 1) . mb_substr($m['last_name'], 0, 1));
?>
    <div class="d-flex gap-3 mb-4" data-id="<?= (int) $m['id_event'] ?>">

    <div class="message-avatar <?php echo $estTech ? 'technician-avatar' : 'employee-avatar' ?>">
        <?php echo htmlspecialchars($initiales) ?>
    </div>

    <div>
        <div class="small mb-1">
            <strong><?= htmlspecialchars($m['first_name'] . ' ' . $m['last_name']) ?></strong>
                <span class="text-secondary ms-2">
                    <?= date('d/m/Y H:i', strtotime($m['date_creation'])) ?>
                </span>
                </div>

                <div class="message-bubble <?= $estTech ? 'technician-bubble' : '' ?>">
                    <?= nl2br(htmlspecialchars($m['message'])) ?>
                </div>
        </div>
</div>
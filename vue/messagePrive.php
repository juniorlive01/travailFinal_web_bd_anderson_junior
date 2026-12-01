<?php 
/** @var array $n */
assert(isset($n), 'La variable $tickets doit être définie.');
assert(is_array($n), 'La variable $tickets doit être un tableau.');
?>
<div class="private-note mb-3" data-id="<?= (int) $n['id_event'] ?>">
    <div class="d-flex justify-content-between flex-wrap gap-2">
        <strong><?= htmlspecialchars($n['first_name'] . ' ' . $n['last_name']) ?></strong>
        <small class="text-secondary">
            <?= date('d/m/Y H:i', strtotime($n['date_creation'])) ?>
        </small>
    </div>
    <p class="mb-0 mt-2"><?= nl2br(htmlspecialchars($n['message'])) ?></p>
</div>
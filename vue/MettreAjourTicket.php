
<?php

/** @var array $ticket */

$titreOnglet = 'Modifier le ticket';
$afficherMenu = true;

$categories = [
    1 => 'Matériel',
    2 => 'Logiciel',
    3 => 'Réseau',
    4 => 'Compte utilisateur',
    5 => 'Impression',
    6 => 'Autre',
];

$priorites = [
    1 => 'Urgente',
    2 => 'Élevée',
    3 => 'Normale',
    4 => 'Faible',
];

$styleEtape = [
    'ouvert'  => ['bg-primary-subtle text-primary-emphasis', 'Ouvert'],
    'encours' => ['bg-warning-subtle text-warning-emphasis', 'En cours'],
    'ferme'   => ['bg-success-subtle text-success-emphasis', 'Fermé'],
];
[$classeEtape, $texteEtape] = $styleEtape[$ticket['etape']];

$ticketFerme = ($ticket['etape'] === 'ferme');

ob_start();

?>

<div class="container py-5">
    <div class="mb-4">
        <p class="text-secondary small mb-1">MES DEMANDES / MODIFIER LE TICKET</p>
        <h1 class="fw-bold">Modifier le ticket #<?= (int) $ticket['id_ticket'] ?></h1>

        <p class="text-secondary">
            Mettez à jour votre demande si la situation a changé.
        </p>
    </div>

    <?php if ($ticketFerme): ?>
        <div class="alert alert-secondary">
            Ce ticket est fermé : il ne peut plus être modifié.
        </div>
    <?php endif; ?>

    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger">
            <?php foreach ($erreurs as $erreur): ?>
                <div><?= htmlspecialchars($erreur) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="ticket-form-card">
                <form method="post" action="index.php?action=mettreAJourTicket">
                    <input type="hidden" name="idTicket" value="<?= (int) $ticket['id_ticket'] ?>">

                    <fieldset <?= $ticketFerme ? 'disabled' : '' ?>>
                        <div class="mb-4">
                            <label for="sujet" class="form-label fw-semibold">
                                Sujet du problème
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="sujet"
                                   name="sujet"
                                   maxlength="150"
                                   value="<?= htmlspecialchars($ticket['title']) ?>"
                                   required>

                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="categorie" class="form-label fw-semibold">
                                    Catégorie
                                </label>

                                <select class="form-select"
                                        id="categorie"
                                        name="categorie"
                                        required>

                                    <?php foreach ($categories as $id => $nom): ?>
                                        <option value="<?= $id ?>"
                                            <?= (int) $ticket['id_category'] === $id ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($nom) ?>
                                        </option>
                                    <?php endforeach; ?>

                                </select>

                            </div>

                            <div class="col-md-6">

                                <label for="priorite" class="form-label fw-semibold">
                                    Priorité
                                </label>
                                <select class="form-select"
                                        id="priorite"
                                        name="priorite"
                                        required>

                                    <?php foreach ($priorites as $id => $nom): ?>
                                        <option value="<?= $id ?>"
                                            <?= (int) $ticket['id_priority'] === $id ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($nom) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold">
                                Description du problème
                            </label>
                            <textarea class="form-control"
                                      id="description"
                                      name="description"
                                      rows="6"
                                      required><?= htmlspecialchars($ticket['description']) ?></textarea>

                            <div class="form-text">
                                Précisez ce qui a changé depuis votre première demande.
                            </div>
                        </div>
                    </fieldset>

                    <div class="mb-4">

                        <span class="form-label fw-semibold d-block">Statut actuel</span>
                        <span class="badge <?= $classeEtape ?> px-3 py-2"><?= $texteEtape ?></span>
                        <div class="form-text">
                            Le statut est géré par l'équipe technique.
                        </div>

                    </div>
                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">

                        <a href="index.php?action=afficherPageMesTickets"
                           class="btn btn-light border">
                            Annuler
                        </a>

                        <?php if (!$ticketFerme): ?>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-save me-2"></i>
                                Enregistrer les modifications
                            </button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php

$contenu = ob_get_clean();

require 'vue/gabarit.php';

?>
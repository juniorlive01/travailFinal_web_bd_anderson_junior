
<?php
/**@var array mesTickets */;
assert(isset($mesTickets));
assert(is_array($mesTickets));
assert(isset($totalTickets));
assert(is_int($totalTickets));
assert(isset($totalEnCours));
assert(is_int($totalEnCours));
assert(isset($totalFermes));
assert(is_int($totalFermes));
$titreOnglet = 'Mes tickets';
$afficherMenu = true;

ob_start();

?>
<!-- on vas doit remplacer tout les données fictives temporaire tels que le No de ticket en des objet dynamiques en JS-->

<div class="container py-5">
    <div class="welcome-banner mb-4">
        <div>
            <span class="small">BESOIN D'ASSISTANCE ?</span>

            <h2 class="mt-2">Un problème informatique ?</h2>

            <p class="mb-3">
                Créez une demande et l'équipe d'Anderson&Junior vous répondra.
            </p>

            <a href="index.php?action=afficherPageNouveauTicket" class="btn btn-light">
                <i class="bi bi-plus-lg me-2"></i>
                Créer un ticket
            </a>
        </div>

        <i class="bi bi-headset banner-icon"></i>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="text-secondary small mb-1">ESPACE EMPLOYÉ / MES DEMANDES</p>

            <h1 class="fw-bold">Mes tickets</h1>

            <p class="text-secondary mb-0">
                 Suivez toutes vos demandes d'assistance ici.
            </p>
        </div>

        <a href="index.php?action=afficherPageNouveauTicket"
           class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>
            Nouveau ticket
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="ticket-summary-card">
                <span>Total des tickets</span>
                <h3><?php echo htmlspecialchars($totalTickets) ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="ticket-summary-card">
                <span>En attente ou en cours</span>
                <h3 class="text-warning"><?php echo htmlspecialchars($totalEnCours) ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="ticket-summary-card">
                <span>Tickets fermés</span>
                <h3 class="text-success"><?php echo htmlspecialchars($totalFermes) ?></h3>
            </div>
        </div>
    </div>

    <!-- Liste des tickets -->
    <!--                <h3>23</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="ticket-summary-card">
                <span>En attente ou en cours</span>
                <h3 class="text-warning">08</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="ticket-summary-card">
                <span>Tickets fermés</span>
                <h3 class="text-success">15</h3>
            </div>
        </div>-->
    <div class="my-tickets-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Toutes mes demandes</h4>
                <!--<p class="text-secondary small mb-0">
                    Consultez l'historique de vos tickets.
                </p>-->
            </div>

            <div class="d-flex flex-wrap gap-2">
                <!-- <div class="input-group ticket-search">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>

                    <input type="text"
                           class="form-control"
                           placeholder="Rechercher...">
                </div> -->

                <select class="form-select ticket-filter">
                    <option value="">Tous les statuts</option>
                    <option value="ouvert">Ouvert</option>
                    <option value="encours">En cours</option>
                    <option value="ferme">Fermé</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Sujet</th>
                        <th>Catégorie</th>
                        <th>Date de création</th>
                        <th>Priorité</th>
                        <th>Statut</th>
                        <th>Éditer</th>
                        <th>Détails</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($mesTickets as $ticket): ?>
                        <?php
                        //boucle pour appliquer le style dependament du sstatut du ticket
                        $styleEtape = [
                            'ouvert'  => ['bg-primary-subtle text-primary-emphasis', 'Ouvert'],
                            'encours' => ['bg-warning-subtle text-warning-emphasis', 'En cours'],
                            'ferme'   => ['bg-success-subtle text-success-emphasis', 'Fermé'],
                        ];
                        [$classeEtape, $texteEtape] = $styleEtape[$ticket['etape']];

                        //boucle pour appliquer le style dependament de la priorite du ticket choisie
                        $stylePriorite = [
                            'Urgente' => 'priority-urgent',
                            'Élevée'  => 'priority-high',
                            'Normale' => 'priority-normal',
                            'Faible'  => 'priority-low',
                        ];
                        $classePriorite = $stylePriorite[$ticket['priorite']] ?? 'priority-normal';
                        ?>

                        <tr>
                            <td class="fw-semibold">#TK-<?php echo $ticket['id_ticket']; ?></td>
                            <td><?php echo htmlspecialchars($ticket['title']) ?></td>
                            <td><?php echo htmlspecialchars($ticket['category_name']) ?></td>
                            <td><?php echo date('d/m/Y', strtotime($ticket['creation_date'])) ?></td>
                            <td><span class="<?php echo $classePriorite ?>"><?php echo htmlspecialchars($ticket['priorite']) ?></span></td>
                            <td><span class="badge <?php echo $classeEtape ?>"><?php echo $texteEtape ?></span></td>
                            <td>
                                <a href="index.php?action=afficherPageMiseAJour&id=<?php echo (int) $ticket['id_ticket'] ?>" class="ticket-action">
                                    <i class="bi bi-arrow-up-right"></i>
                                </a>
                            </td>
                            <td class="fw-semibold">
                                <a href="index.php?action=afficherPageDetailTicket&id=<?php echo (int) $ticket['id_ticket'] ?>"
                                   class="text-decoration-none">
                                    #TK-<?php echo (int) $ticket['id_ticket'] ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    
                </tbody>
            </table>
        </div>

        <!-- Pagination visuelle -->
        <!-- <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="btn-group">

                <button class="btn btn-light border" disabled>
                    <i class="bi bi-chevron-left"></i>
                </button>

                <button class="btn btn-primary">1</button>

                <button class="btn btn-light border">2</button>

                <button class="btn btn-light border">3</button>

                <button class="btn btn-light border">
                    <i class="bi bi-chevron-right"></i>
                </button>

            </div>

        </div> -->
    </div>
</div>

<?php

$contenu = ob_get_clean();

require 'vue/gabarit.php';

?>

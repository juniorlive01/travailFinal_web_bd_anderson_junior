
<?php
 /**@var array mesTickets */;
assert(isset($mesTickets));
assert(is_array($mesTickets));
$titreOnglet = 'Tableau de bord';
$afficherMenu = true;

ob_start();

?>

<div class="dashboard-container container py-5">


    <div class="mb-4">
        <p class="text-secondary small mb-1">TABLEAU DE BORD</p>

        <h1 class="fw-bold">Bonjour, Anderson </h1>

        <p class="text-secondary">
             vos demandes d'assistance...
        </p>
    </div>

    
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

    <div class="row g-3 mb-5">

        <div class="col-md-4">
            <div class="stat-card">
                <i class="bi bi-folder2-open text-primary"></i>
                <h2>08</h2>
                <p>Tickets ouverts</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <i class="bi bi-clock-history text-warning"></i>
                <h2>03</h2>
                <p>Tickets en cours</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <i class="bi bi-check-circle text-success"></i>
                <h2>12</h2>
                <p>Tickets fermés</p>
            </div>
        </div>

    </div>


    <div class="tickets-section">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="fw-bold mb-1">Mes derniers tickets</h4>
                <p class="text-secondary small mb-0">
                    Consultez l'état de vos demandes.
                </p>
            </div>

            <a href="index.php?action=afficherPageMesTickets" class="text-primary text-decoration-none">
                Voir tout <i class="bi bi-arrow-right"></i>
            </a>

        </div>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Sujet</th>
                        <th>Catégorie</th>
                        <th>Date</th>
                        <th>Priorité</th>
                        <th>Statut</th>
                        <th>Details</th>
                        
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($mesTickets as $ticket): ?>
                        <?php
                        $styleEtape = [
                            'ouvert'  => ['bg-primary-subtle text-primary-emphasis', 'Ouvert'],
                            'encours' => ['bg-warning-subtle text-warning-emphasis', 'En cours'],
                            'ferme'   => ['bg-success-subtle text-success-emphasis', 'Fermé'],
                        ];
                        [$classeEtape, $texteEtape] = $styleEtape[$ticket['etape']];
                        ?>
                    <tr>
                        <td class="fw-semibold">#<?php echo $ticket['id_ticket']; ?></td>
                        <td><?php echo htmlspecialchars($ticket['title']) ?></td>
                        <td><?php echo htmlspecialchars($ticket['category_name']) ?></td>
                        <td><?php echo date('d/m/Y', strtotime($ticket['creation_date'])) ?></td>
                        <td><?php echo htmlspecialchars($ticket['priorite']) ?></td>
                        <td><span class="badge <?= $classeEtape ?>"><?= $texteEtape ?></span></td>
                        <td>
                            <a href="index.php?action=afficherPagedetailTickets&id=<?php echo (int) $ticket['id_ticket'] ?>"class="bi bi-eye"></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php

$contenu = ob_get_clean();

require 'vue/gabarit.php';

?>

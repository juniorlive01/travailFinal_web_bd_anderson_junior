
<?php
/** @var array $tickets */
assert(isset($tickets), 'La variable $tickets doit être définie.');
assert(is_array($tickets), 'La variable $tickets doit être un tableau.');
// fais en sort que l'editeur comprenne la variable tickets dans la vue, même si elle est créée dans le contrôleur.

/** @var array $ticketsStatistiques */
assert(isset($ticketsStatistiques), 'La variable $ticketsStatistiques doit être définie.');
assert(is_array($ticketsStatistiques), 'La variable $ticketsStatistiques doit être un tableau.');

/** @var array $categories  */
assert(isset($categories ), 'La variable $categories  doit être définie.');
assert(is_array($categories ), 'La variable $categories  doit être un tableau.');

/** @var array $priorites  */
assert(isset($priorites), 'La variable $priorites  doit être définie.');
assert(is_array($priorites ), 'La variable $priorites  doit être un tableau.');

$titreOnglet = 'Tous les tickets';
$afficherMenu = true;
$espaceTechnicien = true;

$totalTickets = count($ticketsStatistiques);

$ticketsOuverts = 0;
$ticketsEnCours = 0;
$ticketsFermes = 0;

foreach($ticketsStatistiques as $ticket){
    if($ticket['etape'] == 'ouvert'){
        $ticketsOuverts++;
    }
    elseif($ticket['etape'] == 'encours'){
        $ticketsEnCours++;
    }
    if($ticket['etape'] == 'ferme'){
        $ticketsFermes++;
    }
}

ob_start();
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <span class="text-primary fw-semibold small">GESTION DU SUPPORT</span>
            <h2 class="fw-bold mt-2 mb-1">Tous les tickets</h2>
            <p class="text-secondary mb-0">
                Consultez et gérez les demandes des employés.
            </p>
        </div>

        <span class="badge text-bg-primary px-3 py-2">
             <?php echo $totalTickets ?> tickets au total
        </span>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="ticket-summary-card">
                <span>Tickets ouverts</span>
                <h3><?php echo $ticketsOuverts ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="ticket-summary-card">
                <span>Tickets en cours</span>
                <h3><?php echo $ticketsEnCours ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="ticket-summary-card">
                <span>Tickets fermés</span>
                <h3><?php echo $ticketsFermes ?></h3>
            </div>
        </div>

    </div>


    <div class="my-tickets-card">

        <div class="mb-4">
            <h5 class="fw-bold mb-1">Liste des demandes</h5>
            <p class="text-secondary small mb-0">
                Recherchez et filtrez les tickets selon vos besoins.
            </p>
        </div>
        <!-- 
        formulaire pour envoyer les donnees a filtrer en GET -->
                <!-- formulaire pour envoyer les donnees a filtrer en GET -->
        <form method="GET" action="index.php">
            <input type="hidden" name="action" value="afficherPageTousLesTickets">

            <div class="d-flex flex-wrap gap-2 mb-4">

                <!-- recherche -->
                <div class="input-group ticket-search flex-grow-1">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search text-secondary"></i>
                    </span>

                    <input type="search"
                        class="form-control"
                        id="rechercheTicket"
                        name="recherche"
                        placeholder="Rechercher un ticket..."
                        value="<?php echo htmlspecialchars($_GET['recherche'] ?? '') ?>">
                </div>

                <!-- filtre statut -->
                <select class="form-select ticket-filter" name="etape" id="filtreStatut" onchange="this.form.submit()">

                    <option value="" <?php echo empty($_GET['etape']) ? 'selected' : '' ?>>
                        Tous les statuts
                    </option>
                    <option value="ouvert" <?php echo (($_GET['etape'] ?? '') == 'ouvert') ? 'selected' : '' ?>>
                        Ouvert
                    </option>
                    <option value="encours" <?php echo (($_GET['etape'] ?? '') == 'encours') ? 'selected' : '' ?>>
                        En cours
                    </option>
                    <option value="ferme" <?php echo (($_GET['etape'] ?? '') == 'ferme') ? 'selected' : '' ?>>
                        Fermé
                    </option>
                </select>

                <!-- filtre categorie -->
               <select class="form-select ticket-filter" name="categorie" onchange="this.form.submit()">
                <option value="">Toutes les catégories</option>

                <?php foreach ($categories as $categorie): ?>
                    <option value="<?php echo (int)$categorie['id_category'] ?>"
                        <?php echo (($_GET['categorie'] ?? '') == $categorie['id_category']) ? 'selected' : '' ?>>
                        <?php echo htmlspecialchars($categorie['category_name']) ?>
                    </option>
                <?php endforeach; ?>

                </select>

                
                <!-- filtre priorite -->
                <select class="form-select ticket-filter" name="priorite" onchange="this.form.submit()">
                    <option value="">Toutes les priorités</option>

                    <?php foreach ($priorites as $priorite): ?>
                        <?php
                        if (isset($_GET['priorite']) && $_GET['priorite'] == $priorite['id_priority']) {
                            $selected = 'selected';
                        }
                        else {
                            $selected = '';
                        }
                        ?>

                        <option value="<?php echo (int)$priorite['id_priority'] ?>" <?php echo $selected ?>>
                            <?php echo htmlspecialchars($priorite['level_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Employé</th>
                        <th>Sujet</th>
                        <th>Catégorie</th>
                        <th>Priorité</th>
                        <th>Statut</th>
                        <th>Créé le</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <!-- <tr>
                        <td class="fw-semibold">#TK-024</td>
                        <td>Anderson</td>
                        <td>Problème Wi-Fi</td>
                        <td>Réseau</td>
                        <td><span class="priority-urgent">Urgente</span></td>
                        <td><span class="badge text-bg-warning">En cours</span></td>
                        <td>22 nov. 2026</td>
                        <td>
                            <a  href="index.php?action=afficherPageDetailTicketTechnicien" class="ticket-action">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr> -->




                    <!-- affichage des tickets -->
                     <!-- on assigne les class au differents statuts et priorités pour l'affichage -->

                    <?php foreach ($tickets as $ticket): ?>
                        <?php
                        $styleEtape = [
                            'ouvert'  => ['text-bg-primary', 'Ouvert'],
                            'encours' => ['text-bg-warning', 'En cours'],
                            'ferme'   => ['text-bg-success', 'Fermé'],
                        ];
                        [$classeEtape, $texteEtape] = $styleEtape[$ticket['etape']];

                        $stylePriorite = [
                            'Urgente' => 'priority-urgent',
                            'Élevée'  => 'priority-high',
                            'Normale' => 'priority-normal',
                            'Faible'  => 'priority-low',
                        ];
                        $classePriorite = $stylePriorite[$ticket['priorite']] ?? 'priority-normal';
                        ?>

                        <!-- pour chaque ticket on cree un tr avec ses informations -->
                        <!-- htmlspecialchar() pour proteger les champs et données contre les injections XSS et sql -->
                        <tr>
                            <td class="fw-semibold">#<?php echo (int) $ticket['id_ticket'] //(int) pour convertir la valeur de l'Id ticket en entier?></td>

                            <td>
                                <?php echo htmlspecialchars($ticket['first_name'] . ' ' . $ticket['last_name']) ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($ticket['title']) ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($ticket['category_name']) ?>
                            </td>
                            <td>
                                <span class="<?php echo $classePriorite ?>">
                                    <?php echo htmlspecialchars($ticket['priorite']) ?>
                                </span>
                            </td>

                            <!-- statut (table apart)-->
                            <td>
                                <span class="badge <?php echo $classeEtape ?>">
                                    <?php echo htmlspecialchars($texteEtape) ?>
                                </span>
                            </td>

                            <!-- button voir -->
                            <td><?php echo date('d/m/Y', strtotime($ticket['creation_date'])) ?></td>
                            <!-- strotime pour transformer date en valeur pour php -->

                            <td>
                                <!-- transmet l'id du ticket clické au lien -->
                                <a href="index.php?action=afficherPageDetailTicketTechnicien&id=<?php echo (int) $ticket['id_ticket'] ?>"
                                    class="ticket-action">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>



                </tbody>
            </table>
        </div>


        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">
            <small class="text-secondary">
                Affichage de 5 tickets sur 25
            </small>

            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item disabled">
                        <a class="page-link" href="#">Précédent</a>
                    </li>
                    <li class="page-item active">
                        <a class="page-link" href="#">1</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">2</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">3</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">Suivant</a>
                    </li>
                </ul>
            </nav>
        </div>

    </div>
</div>

<?php
$contenu = ob_get_clean();

require 'vue/gabarit.php';
?>

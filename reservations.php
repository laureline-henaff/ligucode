<?php
session_start();

if (empty($_SESSION['nom']) || !in_array($_SESSION['level'] ?? '', ['user', 'admin'], true)) {
    header('Location: index.php');
    exit;
}

require_once __DIR__.'/include/mise_en_page.php';
require_once __DIR__.'/include/reservations.php';

$erreur = '';
$salles = [];
$occupations = [];
$salle = filter_input(INPUT_GET, 'salle', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;

try {
    require_once __DIR__.'/include/_inc_parametres.php';
    $fuseau = new DateTimeZone($FUSEAU_RESERVATIONS ?? 'Europe/Paris');
    $jour = jourReservations($_GET['date'] ?? null, $fuseau);

    $connexionAvecException = true;
    require_once __DIR__.'/include/_inc_connexion.php';
    $salles = sallesMRBS($cnx);
    if (!isset($salles[$salle])) {
        $salle = 0;
    }
    $occupations = occupationsMRBS($cnx, $jour, $salle ? [$salle => $salles[$salle]] : $salles);
} catch (PDOException $exception) {
    error_log('Agenda MRBS : '.$exception->getMessage());
    http_response_code(503);
    $erreur = "L’agenda est temporairement indisponible.";
}

afficherEntete('Réservations', 'reservations');
?>
<div class="page-header">
    <div>
        <h1 class="page-title">Réservations des salles</h1>
        <p class="page-subtitle">Consultez les créneaux occupés dans l’agenda MRBS.</p>
    </div>
</div>

<?php if ($erreur !== '') { afficherMessage($erreur); } else { ?>
<div class="card">
    <div class="card-body">
        <form class="form-grid" action="reservations.php" method="get">
            <div class="field">
                <label for="date">Date</label>
                <input class="input" type="date" id="date" name="date" value="<?php echo e($jour->format('Y-m-d')); ?>" required>
            </div>
            <div class="field">
                <label for="salle">Salle</label>
                <select class="input" id="salle" name="salle">
                    <option value="0">Toutes les salles</option>
                    <?php foreach ($salles as $id => $infos) { ?>
                    <option value="<?php echo e($id); ?>"<?php if ($id === $salle) echo ' selected'; ?>><?php echo e($infos['zone'].' · '.$infos['nom']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Afficher</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Créneaux du <?php echo e($jour->format('d/m/Y')); ?></h2>
    </div>
    <?php if (!$salles) { ?>
    <div class="empty">Aucune salle disponible dans MRBS.</div>
    <?php } elseif (!$occupations) { ?>
    <div class="empty">Aucune réservation pour cette date et cette sélection.</div>
    <?php } else { ?>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Zone</th>
                    <th scope="col">Salle</th>
                    <th scope="col">Début</th>
                    <th scope="col">Fin</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($occupations as $occupation) { ?>
                <tr>
                    <td><?php echo e($occupation['zone']); ?></td>
                    <td><?php echo e($occupation['nom']); ?></td>
                    <td><?php echo e($occupation['debut']->format('d/m/Y H:i')); ?></td>
                    <td><?php echo e($occupation['fin']->format('d/m/Y H:i')); ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <?php } ?>
</div>
<?php } ?>
<?php afficherPied(); ?>

<?php 
	// cette instruction doit toujours être la première ligne du code pour fonctionner!!!!!!!!!!!!!
	session_start();
	// inclusion des paramètres et de la bibliothéque de fonctions ("include_once" peut être remplacé par "require_once")
	require_once ('include/_inc_parametres.php');
    // connexion du serveur web à la base MySQL ("include_once" peut être remplacé par "require_once")
	require_once ('include/_inc_connexion.php');
	// fonctions d'affichage communes
	require_once ('include/mise_en_page.php');

	// liste des digicodes
	$resultat = $cnx->query("select * FROM mrbs_digicode;");
	$lesDigicodes = $resultat->fetchAll(PDO::FETCH_OBJ);
	$resultat->closeCursor();

	afficherEntete("Liste des digicodes", 'digicodes');
?>
<div class="page-header">
    <div>
        <span class="eyebrow">Digicodes</span>
        <h1 class="page-title">Liste des digicodes</h1>
        <p class="page-subtitle">Les codes d'accès actuellement enregistrés.</p>
    </div>
    <a class="btn btn-primary" href="modifierDigicode.php"><?php echo icone('modifier'); ?> Modifier un digicode</a>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Digicodes</h2>
        <span class="count"><?php echo count($lesDigicodes); ?> digicode<?php if (count($lesDigicodes) > 1) echo 's'; ?></span>
    </div>
    <?php if (count($lesDigicodes) == 0) { ?>
    <div class="empty">
        <div class="empty-icon"><?php echo icone('vide'); ?></div>
        <div class="empty-title">Aucun digicode</div>
        <div>Aucun digicode n'est enregistré pour le moment.</div>
    </div>
    <?php } else { ?>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>N° digicode</th>
                    <th>Code digicode</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lesDigicodes as $ligne) { ?>
                <tr>
                    <td><span class="badge"><?php echo icone('digicode'); ?>N° <?php echo e($ligne->id); ?></span></td>
                    <td>
                        <span class="digits">
                            <?php foreach (str_split((string) $ligne->numDigicode) as $caractere) { ?><span><?php echo e($caractere); ?></span><?php } ?>
                        </span>
                    </td>
                    <td class="actions">
                        <!-- ouvre le formulaire de modification avec ce digicode déjà choisi -->
                        <form action="modifierDigicode.php" method="post">
                            <input type="hidden" name="idDigicode" value="<?php echo e($ligne->id); ?>">
                            <button type="submit" class="btn btn-soft btn-sm" aria-label="Modifier le digicode n° <?php echo e($ligne->id); ?>"><?php echo icone('modifier'); ?><span class="btn-label">Modifier</span></button>
                        </form>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <?php } ?>
</div>
<?php afficherPied(); ?>

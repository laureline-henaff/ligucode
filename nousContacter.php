<?php 
	// cette instruction doit toujours être la première ligne du code pour fonctionner!!!!!!!!!!!!!
	session_start();
	// inclusion des paramètres et de la bibliothéque de fonctions ("include_once" peut être remplacé par "require_once")
	include_once ('include/_inc_parametres.php');
    // connexion du serveur web à la base MySQL ("include_once" peut être remplacé par "require_once")
	include_once ('include/_inc_connexion.php');
	// fonctions d'affichage communes
	include_once ('include/mise_en_page.php');

	// adresses mails des utilisateurs
	$resultat = $cnx->query("select email FROM mrbs_users;");
	$lesUtilisateurs = $resultat->fetchAll(PDO::FETCH_OBJ);
	$resultat->closeCursor();

	afficherEntete("Nous contacter", 'contact');
?>
<div class="page-header">
    <div>
        <span class="eyebrow">Messagerie</span>
        <h1 class="page-title">Nous contacter</h1>
        <p class="page-subtitle">Choisissez un ou plusieurs destinataires, puis rédigez votre message.</p>
    </div>
</div>

<form action="envoyerMessage.php" method="post">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Destinataires</h2>
            <span class="count"><?php echo count($lesUtilisateurs); ?> adresse<?php if (count($lesUtilisateurs) > 1) echo 's'; ?></span>
        </div>
        <div class="card-body">
            <div class="recipients">
                <?php foreach ($lesUtilisateurs as $ligne) { ?>
                <label class="recipient" title="<?php echo e($ligne->email); ?>">
                    <input type="checkbox" name="mail[]" value="<?php echo e($ligne->email); ?>">
                    <span class="avatar"><?php echo e(premiereLettre($ligne->email)); ?></span>
                    <span class="email"><?php echo e($ligne->email); ?></span>
                </label>
                <?php } ?>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Message</h2>
        </div>
        <div class="card-body">
            <div class="form-stack contact-form">
                <div class="field">
                    <label for="objet">Objet</label>
                    <input class="input" type="text" id="objet" name="objet" required>
                </div>
                <div class="field">
                    <label for="message">Message</label>
                    <textarea class="input" id="message" name="message" rows="6" required></textarea>
                </div>
                <div class="form-actions">
                    <button class="btn btn-primary" type="submit"><?php echo icone('mail'); ?> Envoyer</button>
                    <button class="btn btn-ghost" type="reset">Annuler</button>
                </div>
            </div>
        </div>
    </div>
</form>
<?php afficherPied(); ?>

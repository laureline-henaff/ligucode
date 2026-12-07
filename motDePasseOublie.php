<?php 
	// cette instruction doit toujours être la première ligne du code pour fonctionner!!!!!!!!!!!!!
	session_start();
	// inclusion des paramètres et de la bibliothéque de fonctions ("include_once" peut être remplacé par "require_once")
	include_once ('include/_inc_parametres.php');
    // connexion du serveur web à la base MySQL ("include_once" peut être remplacé par "require_once")
	include_once ('include/_inc_connexion.php');
	// fonctions d'affichage communes
	include_once ('include/mise_en_page.php');

	afficherEntete("Mot de passe oublié", '', false);
?>
<div class="auth">
    <div class="card auth-card">
        <div class="auth-head">
            <?php echo logo('auth-logo'); ?>
            <h1 class="auth-title">Mot de passe oublié</h1>
            <p class="page-subtitle">Entrez votre adresse e-mail afin de recevoir un nouveau mot de passe.</p>
        </div>
        <div class="card-body">
            <?php
            if (isset($_SESSION['verifAdr']) && $_SESSION['verifAdr'] == false) {
                afficherMessage("Adresse mail inconnue");
            }
            ?>
            <form class="form-stack" action="verifierAdresseMail.php" name="forgetMdp" method="post">
                <div class="field">
                    <label for="txtadr">Adresse mail</label>
                    <input class="input" type="email" id="txtadr" name="txtadr" autocomplete="email" required autofocus>
                </div>
                <button class="btn btn-primary" type="submit"><?php echo icone('mail'); ?> Envoyer</button>
            </form>
            <div class="auth-links">
                <a href="index.php">← Retour à la connexion</a>
            </div>
        </div>
    </div>
</div>
<?php afficherPied(); ?>

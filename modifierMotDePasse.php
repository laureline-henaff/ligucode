<?php 
	// cette instruction doit toujours être la première ligne du code pour fonctionner!!!!!!!!!!!!!
	session_start();
	// inclusion des paramètres et de la bibliothéque de fonctions ("include_once" peut être remplacé par "require_once")
	include_once ('include/_inc_parametres.php');
    // connexion du serveur web à la base MySQL ("include_once" peut être remplacé par "require_once")
	include_once ('include/_inc_connexion.php');
	include_once ('include/codeAleatoire.php');
	// fonctions d'affichage communes
	include_once ('include/mise_en_page.php');

	// le traitement est fait avant tout affichage HTML
	// message à afficher (aucun par défaut) et son type (succes ou erreur)
	$message = "";
	$typeMessage = "erreur";

	if (isset($_GET['action'])&& $_GET['action']=="modifier")
	{
		$mdp1 = $_POST['nouvMdp'];
		$mdp2 = $_POST['confNouvMdp'];
		$mdp = md5($mdp1);
		$verifExistCode = verifExistCode($mdp);
		// vérifie si le mot de passe est identique à l'ancien
		if ($verifExistCode == true)
		{
			$message = "Le mot de passe est identique à l'ancien mot de passe !";
		}
		elseif($mdp1 == $mdp2)
		{
			$mdp1 = md5($mdp1);
			$nom = $_SESSION['nom'];
			$req_pre = $cnx->prepare("Update mrbs_users set password = :mdp1 where name=:name;");
			$req_pre->bindValue(':name', $nom, PDO::PARAM_STR);
			$req_pre->bindValue(':mdp1', $mdp1, PDO::PARAM_STR);
			$req_pre->execute();
			$message = "Le mot de passe a bien été changé !";
			$typeMessage = "succes";
		}
		else
		{
			$message = "Les mots de passe sont incorrects !";
		}
	}

	afficherEntete("Mot de passe", 'motdepasse');
?>
<div class="page-header">
    <div>
        <span class="eyebrow">Mon compte</span>
        <h1 class="page-title">Modifier son mot de passe</h1>
        <p class="page-subtitle">Saisissez deux fois votre nouveau mot de passe.</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php afficherMessage($message, $typeMessage); ?>
        <form class="form-stack" action="modifierMotDePasse.php?action=modifier" method="post">
            <div class="field">
                <label for="nouvMdp">Nouveau mot de passe</label>
                <input class="input" type="password" id="nouvMdp" name="nouvMdp" autocomplete="new-password" required>
            </div>
            <div class="field">
                <label for="confNouvMdp">Confirmer le mot de passe</label>
                <input class="input" type="password" id="confNouvMdp" name="confNouvMdp" autocomplete="new-password" required>
            </div>
            <div class="form-actions">
                <button class="btn btn-primary" type="submit"><?php echo icone('cle'); ?> Modifier</button>
            </div>
        </form>
    </div>
</div>
<?php afficherPied(); ?>

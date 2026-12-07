<?php
	/* ouverture d'une session */
	// cette instruction doit toujours être la première ligne du code pour fonctionner!!!!!!!!!!!!!
	session_start();
	// inclusion des paramètres et de la bibliothéque de fonctions ("include_once" peut être remplacé par "require_once")
	include_once ('include/_inc_parametres.php');
    // connexion du serveur web à la base MySQL ("include_once" peut être remplacé par "require_once")
	include_once ('include/_inc_connexion.php');
	// fonctions d'affichage communes
	include_once ('include/mise_en_page.php');

	// le traitement est fait avant tout affichage HTML pour que les redirections (header) fonctionnent
	// message d'erreur de connexion à afficher (aucun par défaut)
	$erreur = "";

	/* Vérification de la variable action qui ne contient rien lors de la 1ère exécution */
	if (isset($_GET['action'])&& $_GET['action']=="connexion")
	{
		$nom = isset($_POST['txtnom']) ? $_POST['txtnom'] : "";
		$mdp = isset($_POST['txtmdp']) ? $_POST['txtmdp'] : "";
		/* Vérification des champs vides */
		if ($nom=="" OR $mdp=="")
		{
			$erreur = "Merci de bien vouloir renseigner les champs";
		}
		/* Si les champs sont remplis */
		else
		{
			/* recherche de l'utilisateur à partir de son nom et de son mot de passe */
			// préparation de la requête
			$req_pre = $cnx->prepare("SELECT * FROM mrbs_users WHERE name=:nom AND password=:mdp");
			// liaison des variables à la requête préparée
			$req_pre->bindValue(':nom', $nom, PDO::PARAM_STR);
			// dans la base de données de l'application VALRES, les mots de passe sont codés en md5 
			$req_pre->bindValue(':mdp', md5($mdp), PDO::PARAM_STR);
			$req_pre->execute();
			//le résultat est récupéré sous forme d'objet
			$resultat=$req_pre->fetch(PDO::FETCH_OBJ);

			//si aucune ligne trouvée
			if (!$resultat) {
				$erreur = "Vous n'êtes pas enregistré, veuillez contacter l'administrateur !";
			}
			/* Si l'utilisateur a été trouvé  */
			else
			{
				/* sauvegarde de son nom et de son mot de passe dans des variables de session */
				$_SESSION['nom']=$nom;
				$_SESSION['password']=$mdp;

				/* si l'utilisateur connecté est un administrateur ou bien un autre utilisateur */
				if($resultat->level == 2)	{
					$_SESSION['level']='admin';
				}
				elseif($resultat->level == 1) 	{
					$_SESSION['level']='user';
				}
				else
				{
					$_SESSION['level']='none';
				}

				/* appel de la page suivante accueil.php*/
				header("Location: accueil.php");
				exit;
			}
		}
	}
	/* Si l'action est déconnexion */
	elseif (isset($_GET['action']) && $_GET['action']=="deconnexion")
	{
		/* suppression des variables de session */
		session_unset();
		session_destroy();
		/* retour à la page index.php  */
		header("Location: index.php");
		exit;
	}
?>
<?php afficherEntete("Connexion", '', false); ?>
<div class="auth">
    <div class="card auth-card">
        <div class="auth-head">
            <!-- affichage du logo M2L -->
            <?php echo logo('auth-logo'); ?>
            <h1 class="auth-title">Connexion</h1>
            <p class="page-subtitle">Gestion des digicodes de la Maison des Ligues</p>
        </div>
        <div class="card-body">
            <?php
                /* affichage de l'erreur de connexion éventuelle */
                afficherMessage($erreur);
            ?>
            <!-- rappel de cette page lors du clic sur le bouton Se connecter (2ème exécution) -->
            <form class="form-stack" action="index.php?action=connexion" method="post">
                <div class="field">
                    <label for="txtnom">Utilisateur</label>
                    <input class="input" type="text" id="txtnom" name="txtnom" autocomplete="username" value="<?php echo isset($_POST['txtnom']) ? e($_POST['txtnom']) : ''; ?>" autofocus>
                </div>
                <div class="field">
                    <label for="txtmdp">Mot de passe</label>
                    <input class="input" type="password" id="txtmdp" name="txtmdp" autocomplete="current-password">
                </div>
                <button class="btn btn-primary" type="submit">Se connecter <?php echo icone('fleche'); ?></button>
            </form>
            <div class="auth-links">
                <!-- appel de la page motDePasseOublie.php lors du clic sur le lien -->
                <a href="motDePasseOublie.php">Mot de passe oublié ?</a>
            </div>
        </div>
    </div>
</div>
<?php afficherPied(); ?>

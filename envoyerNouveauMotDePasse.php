<?php
// cette instruction session_start() doit toujours être la première ligne du code pour fonctionner!!!!!!!!!!!!!
session_start();
require_once("include/codeAleatoire.php");
// inclusion des paramètres et de la bibliothèque de fonctions ("include_once" peut être remplacé par "require_once")
include_once ('include/_inc_parametres.php');
// connexion du serveur web à la base MyQQL ("include_once" peut être remplacé par "require_once")
include_once ('include/_inc_connexion.php');
// classe outils permettant d'envoyer des mails
include ("include/Outils.class.php");
// fonctions d'affichage communes
include_once ('include/mise_en_page.php');

// le traitement est fait avant tout affichage HTML pour que la redirection (header) fonctionne

// délai (en secondes) avant la redirection
$delai = 3;

// récupération des informations de l'utilisateur
// via les variables de session qui sont stockées dans des variables locales
$adr=$_SESSION['adr'];
$nom=$_SESSION['nom'];
$level=$_SESSION['level'];
// appel de la fonction getCode qui permet d'obtenir un nouveau mdp
$mdp=getCode();

$verif=true;
// le message affiché est-il un succès ? (non par défaut)
$succes=false;
try 
{
	// préparation de la requête : mise à jour du mot de passe crypté
	$req_pre = $cnx->prepare("UPDATE mrbs_users SET password = :mdp WHERE email = :adr");
	// liaison des variables à la requête préparée
	$req_pre->bindValue(':mdp', md5($mdp), PDO::PARAM_STR);
	$req_pre->bindValue(':adr', $adr, PDO::PARAM_STR);
	$req_pre->execute();
}
catch (exception $e)
{
	$verif =false;
}

if ($verif == false)
{
	// échec : retour au formulaire « mot de passe oublié »
	$message_page = "La vérification a échoué, veuillez réessayer ultérieurement";
	header("Refresh: $delai; url=motDePasseOublie.php");
}
else
{
	// succès : retour à la page de connexion
	header("Refresh: $delai; url=index.php");

	// construction du mail
	$message= "Bonjour Madame,Monsieur " . $nom .". ".utf8_decode ("Conformément à votre demande, votre mot de passe vient de vous être renvoyé")."
Vos Informations :  
Votre identifiant : ".$nom." 
Votre Mot de Passe : ".$mdp."";
	$sujet = "Mot de passe de l'application Maison des Ligues";

	// le mail n'est envoyé que si le mot de passe a bien été enregistré
	if (Outils::envoyerMail ($adr, $sujet, $message, "delasalle.sio.crib@gmail.com"))
	{
		$message_page = "Le mot de passe a été réinitialisé avec succès";
		$succes = true;
	}
	else
	{
		$message_page = "L'envoi du mail a échoué, veuillez réessayer ultérieurement";
	}
}

// les informations de l'utilisateur ne sont plus utiles
session_destroy();

afficherEntete("Réinitialiser le mot de passe", '', false);
?>
<div class="auth">
    <div class="card auth-card">
        <div class="auth-head">
            <?php echo logo('auth-logo'); ?>
            <h1 class="auth-title">Réinitialiser le mot de passe</h1>
        </div>
        <div class="card-body">
            <?php afficherMessage($message_page, $succes ? 'succes' : 'erreur'); ?>
            <p class="auth-note">Vous allez être redirigé dans <?php echo e($delai); ?> secondes…</p>
        </div>
    </div>
</div>
<?php afficherPied(); ?>

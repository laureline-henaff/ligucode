<?php 
	// cette instruction doit toujours être la première ligne du code pour fonctionner!!!!!!!!!!!!!
	session_start();
	// inclusion des paramètres et de la bibliothéque de fonctions ("include_once" peut être remplacé par "require_once")
	include_once ('include/_inc_parametres.php');
    
	// connexion du serveur web à la base MySQL ("include_once" peut être remplacé par "require_once")
	include_once ('include/_inc_connexion.php');
	// fonctions d'affichage communes
	include_once ('include/mise_en_page.php');

	$nom = isset($_SESSION['nom']) ? $_SESSION['nom'] : '';
	$niveau = isset($_SESSION['level']) ? $_SESSION['level'] : 'none';

	afficherEntete("Accueil", 'accueil');
?>
<section class="hero">
    <span class="eyebrow">Maison des Ligues</span>
    <h1 class="page-title">Bienvenue, <?php echo e($nom); ?></h1>
    <p class="page-subtitle">Consultez et modifiez les digicodes d'accès aux salles en quelques clics.</p>
    <span class="badge"><?php echo icone($niveau == 'admin' ? 'bouclier' : 'utilisateur'); ?>Niveau : <?php echo e(libelleNiveau($niveau)); ?></span>
</section>

<div class="tiles">
    <?php if (!empty($nom) && in_array($niveau, ['user', 'admin'], true)) { ?>
    <a class="tile" href="reservations.php">
        <span class="tile-icon"><?php echo icone('calendrier'); ?></span>
        <span class="tile-title">Réservations</span>
        <span class="tile-text">Consulter les créneaux occupés par salle.</span>
        <span class="tile-link">Voir l’agenda →</span>
    </a>
    <?php } ?>
    <a class="tile" href="listeDigicodes.php">
        <span class="tile-icon"><?php echo icone('digicode'); ?></span>
        <span class="tile-title">Digicodes</span>
        <span class="tile-text">La liste de tous les digicodes enregistrés.</span>
        <span class="tile-link">Voir la liste →</span>
    </a>
    <a class="tile" href="modifierDigicode.php">
        <span class="tile-icon"><?php echo icone('modifier'); ?></span>
        <span class="tile-title">Modifier un digicode</span>
        <span class="tile-text">Remplacer un digicode par un nouveau code.</span>
        <span class="tile-link">Modifier →</span>
    </a>
    <a class="tile" href="modifierMotDePasse.php">
        <span class="tile-icon"><?php echo icone('cle'); ?></span>
        <span class="tile-title">Mot de passe</span>
        <span class="tile-text">Changer le mot de passe de votre compte.</span>
        <span class="tile-link">Changer →</span>
    </a>
    <a class="tile" href="nousContacter.php">
        <span class="tile-icon"><?php echo icone('mail'); ?></span>
        <span class="tile-title">Nous contacter</span>
        <span class="tile-text">Envoyer un message aux utilisateurs.</span>
        <span class="tile-link">Écrire →</span>
    </a>
</div>
<?php afficherPied(); ?>

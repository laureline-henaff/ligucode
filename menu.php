<?php
// Onglets du menu (inclus par afficherEntete, $actif désigne l'onglet de la page affichée)
$onglets = array(
	'accueil'     => array('accueil.php', 'Accueil', 'accueil'),
	'reservations' => array('reservations.php', 'Réservations', 'calendrier'),
	'digicodes'   => array('listeDigicodes.php', 'Digicodes', 'digicode'),
	'modifier'    => array('modifierDigicode.php', 'Modifier le digicode', 'modifier'),
	'motdepasse'  => array('modifierMotDePasse.php', 'Mot de passe', 'cle'),
	'contact'     => array('nousContacter.php', 'Nous contacter', 'mail'),
	'deconnexion' => array('index.php?action=deconnexion', 'Déconnexion', 'sortie'),
);
if (empty($_SESSION['nom']) || !in_array($_SESSION['level'] ?? '', ['user', 'admin'], true)) {
	unset($onglets['reservations']);
}
?>
<nav class="nav">
<?php foreach ($onglets as $cle => $onglet) { ?>
	<a href="<?php echo $onglet[0]; ?>"<?php if ($cle == $actif) echo ' class="active" aria-current="page"'; ?>><?php echo icone($onglet[2]).e($onglet[1]); ?></a>
<?php } ?>
</nav>

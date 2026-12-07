<?php
// Onglets du menu (inclus par afficherEntete, $actif désigne l'onglet de la page affichée)
$onglets = array(
	'accueil'     => array('accueil.php', 'Accueil', 'accueil'),
	'digicodes'   => array('listeDigicodes.php', 'Digicodes', 'digicode'),
	'modifier'    => array('modifierDigicode.php', 'Modifier le digicode', 'modifier'),
	'motdepasse'  => array('modifierMotDePasse.php', 'Mot de passe', 'cle'),
	'contact'     => array('nousContacter.php', 'Nous contacter', 'mail'),
	'deconnexion' => array('index.php?action=deconnexion', 'Déconnexion', 'sortie'),
);
?>
<nav class="nav">
<?php foreach ($onglets as $cle => $onglet) { ?>
	<a href="<?php echo $onglet[0]; ?>"<?php if ($cle == $actif) echo ' class="active" aria-current="page"'; ?>><?php echo icone($onglet[2]).e($onglet[1]); ?></a>
<?php } ?>
</nav>

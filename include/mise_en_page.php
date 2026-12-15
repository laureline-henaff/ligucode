<?php
// Fonctions d'affichage communes à toutes les pages de l'application

// Échapper une valeur avant de l'afficher dans la page
function e($valeur)
{
	return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

// Petites icônes SVG utilisées dans l'interface
function icone($nom)
{
	$icones = array(
		'accueil'     => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M10 21v-6h4v6"/>',
		'cle'         => '<circle cx="7.5" cy="15.5" r="4.5"/><path d="m10.7 12.3 9.8-9.8"/><path d="m16 7 3 3"/><path d="m18.5 4.5 2 2"/>',
		'digicode'    => '<rect x="5" y="2" width="14" height="20" rx="2"/><path d="M9 7h.01M12 7h.01M15 7h.01M9 11h.01M12 11h.01M15 11h.01M9 15h.01M12 15h.01M15 15h.01M12 18.5h.01"/>',
		'calendrier'  => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',
		'modifier'    => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>',
		'mail'        => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/>',
		'sortie'      => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/>',
		'utilisateur' => '<circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v1"/>',
		'bouclier'    => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
		'fleche'      => '<path d="M5 12h14"/><path d="M13 6l6 6-6 6"/>',
		'retour'      => '<path d="M19 12H5"/><path d="M11 18l-6-6 6-6"/>',
		'alerte'      => '<circle cx="12" cy="12" r="9"/><path d="M12 8v4"/><path d="M12 16h.01"/>',
		'ok'          => '<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',
		'vide'        => '<circle cx="12" cy="12" r="9"/><path d="M8 15s1.5-2 4-2 4 2 4 2"/><path d="M9 9h.01M15 9h.01"/>',
	);
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
		.$icones[$nom].'</svg>';
}

// Logo de la Maison des Ligues : la largeur et la hauteur réelles de l'image
// sont indiquées pour que le navigateur conserve ses proportions
function logo($classe)
{
	return '<img class="'.$classe.'" src="images/logo.png" alt="Maison des Ligues" width="333" height="300">';
}

// Libellé du niveau de l'utilisateur connecté
function libelleNiveau($niveau)
{
	$libelles = array('admin' => 'Administrateur', 'user' => 'Utilisateur', 'none' => 'Visiteur');
	return isset($libelles[$niveau]) ? $libelles[$niveau] : 'Visiteur';
}

// Première lettre d'un texte, en majuscule
function premiereLettre($texte)
{
	if (function_exists('mb_substr')) {
		return mb_strtoupper(mb_substr((string) $texte, 0, 1, 'UTF-8'), 'UTF-8');
	}
	return strtoupper(substr((string) $texte, 0, 1));
}

// Message d'information ou d'erreur
function afficherMessage($message, $type = 'erreur')
{
	if ($message == "") {
		return;
	}
	if ($type == 'succes') {
		echo '<div class="alert alert-success" role="status">'.icone('ok').'<div>'.e($message).'</div></div>';
	} else {
		echo '<div class="alert alert-error" role="alert">'.icone('alerte').'<div>'.e($message).'</div></div>';
	}
}

// Haut de page commun : <head>, barre de navigation (pages de l'espace connecté)
// ou page centrée sans menu (connexion, mot de passe oublié)
function afficherEntete($titre, $actif = '', $avecMenu = true)
{
	echo '<!DOCTYPE html>';
	echo '<html lang="fr">';
	echo '<head>';
	echo '<meta charset="utf-8">';
	echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
	echo '<title>'.e($titre).' - Maison des Ligues</title>';
	echo '<link href="./styles/style.css" rel="stylesheet" type="text/css">';
	echo '</head>';
	echo '<body>';
	if ($avecMenu) {
		echo '<header class="topbar"><div class="topbar-inner">';
		echo '<a class="brand" href="accueil.php">'.logo('brand-logo');
		echo '<span class="brand-text">ligucode<small>Maison des Ligues</small></span></a>';
		include("menu.php");
		echo '</div></header>';
		echo '<main class="page">';
	} else {
		echo '<main class="page page-auth">';
	}
}

// Bas de page commun
function afficherPied()
{
	echo '</main>';
	echo '<footer class="footer"><strong>ligucode</strong> · les digicodes de la Maison des Ligues</footer>';
	echo '</body>';
	echo '</html>';
}

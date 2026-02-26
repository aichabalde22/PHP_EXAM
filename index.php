<?php

$route = "http://localhost/projet_examen/public/";
include_once "includes/header.php";
include_once "includes/navbar.php";
include_once "includes/sidebar.php";
include_once "traitements/requete.php";


$codeClasse = $_GET['modifEtu'] ?? ''; //recupere le code classe
$nomNiveau = $_GET['niv'] ?? ''; //recupere le niveau
$page= "accueil";

if (isset( $_GET["page"] )) {
    $page= $_GET["page"];
}


$niveau=listerNiveau();
$niveau_choisi = isset($_GET['niv']) ? $_GET['niv'] : ""; 

if ($niveau_choisi != "") {
    $classe = listerClasseParNiveau($niveau_choisi); 
} else {
    $classe = []; 
}


if (isset($_GET['page']) && $_GET['page'] == 'modifierClasse') {
    if (isset($_GET['modifier'])) {
        $classe_a_modifier = getClasseByCode($_GET['modifier']);
        $niveau_choisi = $classe_a_modifier['nomNiveau']; // je recupere le niveau associé
    }
}

if (isset($_GET['page']) && $_GET['page'] == 'modifierEtudiant') {
    $codeClasse = $_GET['modifEtu'] ?? '';
    $nomNiveau=$_GET['niv'] ?? '';
    if (isset($_GET['modifmod'])) {
        $module_a_modifier = getModById($_GET['modifmod']);

        // $niveau_choisi = $etudiant_a_modifier['nomNiveau']; // je recupere le niveau associé
    }
}



if (isset($_GET['page']) && $_GET['page'] == 'listerEtudiant') {
    
    // je récupère les valeurs depuis l'URL (?modifEtu=...&niv=...)
    $codeClasse = $_GET['modifEtu'] ?? '';
    $nomNiveau=$_GET['niv'] ?? '';
    $etudiants=listerEtudiantParClasse($codeClasse,$nomNiveau);
    
    // include("pages/listerEtudiant.php");
}

if (isset($_GET['page']) && $_GET['page'] == 'indexModule') {
    // je récupère le code de la classe depuis l'URL (envoyé par le bouton Voir Modules)
    $codeClasse = $_GET['modifEtu'] ?? ''; 
    $nomNiveau = $_GET['niv'] ?? '';
    // j' appelle la fonction de listing
    $module = listerModuleParClasse($codeClasse);

    // Pour la modification
    if (isset($_GET['modifmod'])) {
        $module_a_modifier = getModById($_GET['modifmod']);
    }
}


if (file_exists("pages/$page.php")){
    include "pages/$page.php";
}else{
    include "pages/erreur404.php";
}




include "includes/footer.php";

?>
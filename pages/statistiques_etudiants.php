<?php
// Appel des fonctions créées dans requete.php
$meilleurEtuClasse = getMeilleurEtudiantClasse($_GET['codeClasse']); // Question B3
$meilleurEtuNiveau = getMeilleurEtudiantNiveau($_GET['niv']);       // Question B4
$étudiantsPlusQueMoyenne = getEtudiantsAuDessusMoyenneClasse($_GET['codeClasse']); // Question B5
?>
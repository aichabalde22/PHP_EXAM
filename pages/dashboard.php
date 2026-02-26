<?php
$stats = getStatsGlobales(); //
$etudiants = getAllEtudiants(); 
?>

<div class="container mt-4">
    <h1 class="text-center">Tableau de Bord Académique</h1>
    
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card bg-primary text-white text-center p-3">
                <h3>Classes : <?= $stats['nb_classes'] ?></h3>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-success text-white text-center p-3">
                <h3>Étudiants inscrits : <?= $stats['nb_etudiants'] ?></h3>
            </div>
        </div>
    </div>

    <table class="table table-striped border">
        <thead class="bg-dark text-white">
            <tr>
                <th>Matricule</th>
                <th>Nom Complet</th>
                <th>Moyenne (Hors TP)</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($etudiants as $e): 
                // Question D1 : Calcul de la moyenne sans les TP
                $moyenne = calculerMoyenneEtudiant($e['matricule']); 
                
                // Question E1 : Détermination du statut
                $statut = "";
                $classeBadge = "";
                if ($moyenne >= 10) {
                    $statut = "Admis";
                    $classeBadge = "bg-success";
                } elseif ($moyenne >= 5) {
                    $statut = "Ajourné";
                    $classeBadge = "bg-warning";
                } else {
                    $statut = "Exclu";
                    $classeBadge = "bg-danger";
                }
            ?>
            <tr>
                <td><?= htmlspecialchars($e['matricule']) ?></td>
                <td><?= htmlspecialchars($e['nom'] . ' ' . $e['prenom']) ?></td>
                <td><strong><?= $moyenne ?> / 20</strong></td>
                <td><span class="badge <?= $classeBadge ?>"><?= $statut ?></span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
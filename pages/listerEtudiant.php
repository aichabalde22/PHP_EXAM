<!-- ==== LISTE DES etudiants ==== -->
<a href="index.php?page=ajouterEtudiant&modifEtu=<?= $codeClasse ?>&niv=<?= $nomNiveau ?>" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Retour au Formulaire
</a>
<?php if ($etudiants): ?>
<!-- <div class="card mb-4 col-md-8"> -->
        <h2 class="mb-3">Liste des Etudiants</h2>

        <table class="table table-bordered">
            <tr>
                <th>Matricule</th>
                <th>Prenom</th>
                <th>Nom</th>
                <th>Adresse</th>
                <th>Télephone</th>
                <th>Nom de la Classe</th>
                <th>Niveau</th>
                <th>Action</th>
            </tr>
            <?php foreach ($etudiants as $etu): ?>
                <tr>
                    <td><?= htmlspecialchars($etu['matricule']) ?></td>
                    <td><?= htmlspecialchars($etu['prenom']) ?></td>
                    <td><?= htmlspecialchars($etu['nom']) ?></td>
                    <td><?= htmlspecialchars($etu['adresse']) ?></td>
                    <td><?= htmlspecialchars($etu['tel']) ?></td>
                    <td><?= htmlspecialchars($etu['codeClasse']) ?></td>
                    <td><?= htmlspecialchars($etu['nomNiveau']) ?></td>
                    <td>
                      
                        <a href="index.php?page=modifierEtudiant&matricule=<?= $etu['matricule'] ?>&modifEtu=<?= $etu['codeClasse'] ?>&niv=<?= $etu['nomNiveau'] ?>"
                            class="btn btn-sm btn-warning">
                         Modifier
                        </a>

                       
                        <a href="traitements/action.php?Suppmatricule=<?= $etu['matricule'] ?>&codeClasse=<?= $etu['codeClasse'] ?>&niv=<?= $etu['nomNiveau'] ?>"
                             class="btn btn-sm btn-danger"
                             onclick="return confirm('Voulez vous vraiment supprimer cet etudiant ?');">
                             Supprimer
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            
        </table>
    
    <?php else: ?>
    <div class="col-12 text-center">
        <p class="alert alert-info">Aucun etudiant trouvé dans cette classe.</p>
    </div>
<?php endif; ?>


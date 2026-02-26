<a href="index.php?page=listerEtudiant&modifEtu=<?= $codeClasse ?>&niv=<?= $nomNiveau ?>" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Retour à la liste
</a>

<div class="row">
    <!-- ==== FORMULAIRE MODIFICATION ==== -->
    <div class="card mb-4 col-md-4">
        <div class="card-header bg-primary text-white">
            <?="Modifier un etudiant"?>
        </div>
        <div class="card-body">
            <form method="POST" action="http://localhost/projet_examen/traitements/action.php">

                

                <?php if (isset($etudiant_a_modifier)): ?>
                    <input type="hidden" name="matricule" value="<?= $etudiant_a_modifier['matricule'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Prenom</label>
                    <input type="text" class="form-control" name="prenom" required
                        value="<?= $etudiant_a_modifier['prenom'] ?? '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" class="form-control" name="nom" required
                        value="<?= $etudiant_a_modifier['nom'] ?? '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Adresse</label>
                    <input type="text" class="form-control" name="adresse" required
                        value="<?= $etudiant_a_modifier['adresse'] ?? '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Téléphone</label>
                    <input type="text" class="form-control" name="tel" required
                        value="<?= $etudiant_a_modifier['tel'] ?? '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Nom de la Classe</label>
                    <input type="text" class="form-control" name="codeClasse" required
                        value="<?= $etudiant_a_modifier['codeClasse'] ?? '' ?>" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Niveau</label>
                    <input type="text" class="form-control" name="nomNiveau" required
                        value="<?= $etudiant_a_modifier['nomNiveau'] ?? '' ?>" readonly>
                </div>
               
                <button type="submit" class="btn btn-success" name="modifEtudiant">
                    Modifier
                </button>

                 

            </form>
        </div>
    </div>

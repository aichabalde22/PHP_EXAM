
<!-- Modifier une classe -->
 <a href="index.php?page=listerClasse&niv=<?= $niveau_choisi ?>" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Retour
</a>
    <div class="card mb-4 col-md-4">
        <div class="card-header bg-primary text-white">
            <?="Modifier une classe"?>
        </div>
        <div class="card-body">
            <form method="POST" action="http://localhost/projet_examen/traitements/action.php">
                <input type="hidden" name="ancien_code_classe" value="<?= $classe_a_modifier['code_classe'] ?? '' ?>">
               

                <div class="mb-3">
                    <label class="form-label">Nom de la Classe</label>
                    <input type="text" class="form-control" name="code_classe" required
                        value="<?= htmlspecialchars($classe_a_modifier['code_classe'] ?? '' )?>">
                </div>

                
                <div class="mb-3">
                     <label class="form-label">Niveau</label>
                    <input class="form-control" type="text" name="nomNiveau" 
                    value="<?= htmlspecialchars($classe_a_modifier['nomNiveau'] ?? '') ?>" readonly>
                </div>
                

                <button type="submit" class="btn btn-success" name="modifCla">
                    Modifier
                </button>

                <?php if ($classe_a_modifier): ?>
                    <a href="index.php?page=listerClasse&niv=<?= $niveau_choisi ?>" class="btn btn-secondary">Annuler</a>
                <?php endif; ?>

            </form>
        </div>
    </div>

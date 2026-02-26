<?php
// On récupère tous les modules pour pouvoir les sélectionner
// Vous devez avoir une fonction getModules() dans requete.php
$tousLesModules = getAllModules(); 
?>



<div class="container mt-4">
    <h2 class="text-center mb-4">Gestion des Évaluations</h2>

    <div class="card mb-4 col-md-8 offset-2">
        <div class="card-header bg-primary text-white">Ajouter une nouvelle note</div>
        <div class="card-body">
            <form method="POST" action="http://localhost/projet_examen/traitements/action.php">
                <input type="hidden" name="action" value="ajouterEvaluation">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Matricule Étudiant</label>
                        <input type="text" name="matricule" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Module</label>
                        <select name="id_module" class="form-select">
                            <?php foreach ($tousLesModules as $m): ?>
                            <option value="<?= $m['id_module'] ?>"><?= htmlspecialchars($m['nom']) ?></option>
                        <?php endforeach; ?>
                                            </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Type</label>
                        <select name="typeEva" class="form-select">
                            <option value="devoir">Devoir</option>
                            <option value="examen">Examen</option>
                            <option value="TP">TP (Exclu de la moyenne)</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Note / 20</label>
                        <input type="number" name="note" step="0.25" min="0" max="20" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-success w-100" name="saveNote">Enregistrer la note</button>
            </form>
        </div>
    </div>
</div>
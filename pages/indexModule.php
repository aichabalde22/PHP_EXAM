<?php
// Initialisation des variables pour éviter les "Undefined variable"
$module = $module ?? []; 
$module_a_modifier = $module_a_modifier ?? null;
?>

<a href="index.php?page=listerClasse&niv=<?= isset($_GET['niv']) ? htmlspecialchars($_GET['niv']) : '' ?>" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Retour
</a>
<?php if (isset($_GET['error']) && $_GET['error'] == 'doublon'): ?>
    <div class="alert alert-warning col-md-6 offset-3 text-center py-2">
        <strong>Erreur :</strong> Ce module existe déjà dans cette classe (Casse ignorée).
    </div>
<?php endif; ?>


<h1 class="text-center mb-4">Gestion des Modules</h1>

<div class="card mb-4 col-md-6 offset-3">
    <div class="card-header bg-primary text-white">
        <?= isset($module_a_modifier) ? "Modifier un module" : "Ajouter un module" ?>
    </div>

    <div class="card-body">
        <form method="POST" action="traitements/action.php">

            <input type="hidden" name="action" value="<?= $module_a_modifier ? "modifier" : "ajouter" ?>">
            
            <div class="mb-3">
                <label class="form-label text-secondary">Nom de la Classe</label>
                <input type="text" class="form-control bg-light" name="codeClasse" 
                       value="<?= htmlspecialchars($_GET['modifEtu'] ?? ($module_a_modifier['codeClasse'] ?? '')) ?>" 
                       readonly>
            </div>
            
            <?php if (!empty($module_a_modifier)): ?>
                <input type="hidden" name="id_module" value="<?= $module_a_modifier['id_module'] ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label">Libelle</label>
                <input type="text" class="form-control" name="nom" required
                       value="<?= htmlspecialchars($module_a_modifier['nom'] ?? '') ?>">
            </div>

            <button type="submit" class="btn btn-success" name="ajoutModule">
                <?= isset($module_a_modifier) ? "Enregistrer les modifications" : "Ajouter le module" ?>
            </button>

            <?php if (!empty($module_a_modifier)): ?>
                <a href="index.php?page=indexModule&modifEtu=<?= htmlspecialchars($_GET['modifEtu']) ?>&niv=<?= htmlspecialchars($_GET['niv']) ?>" class="btn btn-secondary">Annuler</a>
            <?php endif; ?>

        </form>
    </div>
</div>

<h2 class="mb-3">Liste des Modules</h2>

<div class="row">
    <?php if (!empty($module)): ?>
        <?php foreach ($module as $m): ?>
            <div class="col-md-4">
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">

                        <h1 class="card-text h4">
                            <?= htmlspecialchars($m['nom']) ?>
                        </h1>

                        <hr>

                        <a href="index.php?page=indexModule&modifmod=<?= $m['id_module'] ?>&modifEtu=<?= htmlspecialchars($_GET['modifEtu'] ?? $m['codeClasse']) ?>&niv=<?= htmlspecialchars($_GET['niv'] ?? '') ?>" 
                           class="btn btn-sm btn-primary">
                            Modifier
                        </a>

                        <a href="traitements/action.php?suppmod=<?= $m['id_module'] ?>&modifEtu=<?= htmlspecialchars($_GET['modifEtu'] ?? $m['codeClasse']) ?>&niv=<?= htmlspecialchars($_GET['niv'] ?? '') ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Voulez vous vraiment supprimer ce module ?');">
                            Supprimer
                        </a>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12 text-center">
            <p class="alert alert-info">Aucun Module trouvé dans la base de donnée.</p>
        </div>
    <?php endif; ?>
</div>
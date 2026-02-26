<?php
// j'initialise des variables pour éviter les "Undefined variable"
$classe = $classe ?? []; 


?>


    




        <!-- ==== LISTE DES Classe ==== -->
         <a href="index.php?page=indexNiveau" class="btn btn-secondary">
             <i class="bi bi-arrow-left"></i> Retour
        </a>
        <h2 class="mb-3"><?= $niveau_choisi ?> : 
        Liste des Classes</h2>

<div class="row">
    <?php if ($classe): ?>
        <?php foreach ($classe as $cla): ?>
            <div class="col-md-4">
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">

                        <h5 class="card-title">
                            <?= htmlspecialchars($cla['code_classe']) ?>
                        </h5>

                        
                
                       <div class="row g-2 mb-2">
        <div class="col-6">
            <a href="index.php?page=modifierClasse&modifier=<?= $cla['code_classe'] ?>" 
               class="btn btn-sm btn-primary w-100">
               Modifier
            </a>
        </div>
        <div class="col-6">
            <a href="traitements/action.php?supprimer=<?= $cla['code_classe'] ?>&niv=<?=$niveau_choisi ?>" 
               class="btn btn-sm btn-danger w-100" 
               onclick="return confirm('Supprimer ?');">
               Supprimer
            </a>
        </div>
    </div>

    <div class="row g-2 mb-2">
        <div class="col-12">
            <a href="index.php?page=indexModule&modifEtu=<?= $cla['code_classe'] ?>&niv=<?=$niveau_choisi ?>" 
               class="btn btn-sm btn-success w-100">
               Voir Modules
            </a>
        </div>
    </div>

    <div class="row g-2">
        <div class="col-12">
            <a href="index.php?page=ajouterEtudiant&modifEtu=<?= $cla['code_classe'] ?>&niv=<?=$niveau_choisi ?>" 
               class="btn btn-sm btn-warning w-100">
               Gestion Etudiant
            </a>
        </div>
    </div>
                      
                      



                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12 text-center">
            <p class="alert alert-info">Aucune classe trouvée dans la base de données.</p>
        </div>
    <?php endif; ?>
</div>
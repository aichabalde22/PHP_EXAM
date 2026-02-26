        <!-- ==== FORMULAIRE AJOUT  ==== -->
        <a href="index.php?page=indexNiveau" class="btn btn-secondary">
             <i class="bi bi-arrow-left"></i> Retour
        </a>
        <div class="card mb-4 col-md-6 offset-3">
            <div class="card-header bg-primary text-white">
                <?= "Ajouter une classe" ?>
            </div>

            <div class="card-body">
                <form method="POST" action="http://localhost/projet_examen/traitements/action.php">
                    
                    <h3>Ajout d'une classe pour : <?= htmlspecialchars($niveau_choisi) ?></h3>
                    
                    <?php if (isset($_GET["error"])) :  ?>
                    
                    <div class="mb-3 alert alert-danger">
                        Classe déja existant
                    </div>
                    <?php endif;?> 
                    
                    <input type="hidden" name="action" value="<?= "ajouter" ?>">
                        
                    

                    <div class="mb-3">
                        <label class="form-label">Nom de la Classe</label>
                        <input class="form-control" name="code_classe" >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Niveau</label>
                        <input class="form-control" type="" name="nomNiveau" value="<?= $niveau_choisi ?>" readonly>
                    </div>

                    
                    <button type="submit" class="btn btn-success" name="ajoutClas">
                        Ajouter une classe
                    </button>

                    <button type="reset" class="btn btn-danger">
                        Reset
                    </button>

                </form>
            </div>
        </div>
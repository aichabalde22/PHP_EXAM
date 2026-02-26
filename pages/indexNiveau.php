
 <h1 class="text-center mb-4">Gestion de Niveau/Classe</h1>

        <!-- ==== FORMULAIRE AJOUT / MODIFICATION ==== -->
         
<div class="card mb-4 col-md-6 offset-3">
            <div class="card-header bg-primary text-white">
                <?= "Ajouter un niveau" ?>
            </div>

            <div class="card-body">
                <form method="POST" action="http://localhost/projet_examen/traitements/action.php">
                    <?php if (isset($_GET["error"])) :  ?>
                    
                    <div class="mb-3 alert alert-danger">
                        Niveau déja existant
                    </div>
                    <?php endif;?>
                    <div class="mb-3">
                        <label class="form-label">Nom du Niveau</label>
                        <select name="nom_niveau" class="form-control">
                            <option value="">Sélectionner un niveau</option>
                            <option value="LICENCE 1">LICENCE 1</option>
                            <option value="LICENCE 2">LICENCE 2</option>
                            <option value="LICENCE 3">LICENCE 3</option>
                            <option value="MASTER 1">MASTER 1</option>
                            <option value="MASTER 2">MASTER 2</option>

                        </select>
                       
                    </div>

                    

                    <button type="submit" class="btn btn-success" name="ajoutniv">Ajouter un niveau
                    </button>
                    <button type="reset" class="btn btn-danger" >Reset
                    </button>
                    

                </form>
            </div>
        </div>

        
        <!-- ==== LISTE DES TÂCHES ==== -->
        <h2 class="mb-3">Liste des Niveaux</h2>

<div class="row">
    <?php if ($niveau): ?>
        <?php foreach ($niveau as $niv): ?>
            <div class="col-md-4">
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                            
                        <h5 class="card-title">
                            <?= htmlspecialchars($niv['nom_niveau']) ?>
                        </h5>
                       


                        <div class="d-flex justify-content-between">
                           <a href="?page=ajouterClasse&niv=<?= $niv['nom_niveau'] ?>" class="btn btn-sm btn-success">
                                Ajouter une classe
                            </a>
                              
                            
                                 <a href="?page=listerClasse&niv=<?= $niv['nom_niveau']?>" class="btn btn-warning text-reset text-decoration-none">
                                    Afficher ses classes</a>       
                        
                        </div>

                       

                       
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12 text-center">
            <p class="alert alert-info">Aucune tâche trouvée dans la base de données.</p>
        </div>
    <?php endif; ?>
</div>
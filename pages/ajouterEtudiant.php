     
     <!-- ==== FORMULAIRE AJOUT  ==== -->
        <a href="index.php?page=listerClasse&niv=<?= $niveau_choisi ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
        <a href="index.php?page=listerEtudiant&modifEtu=<?= $_GET['modifEtu'] ?>&niv=<?= $_GET['niv']?>" class="btn btn-secondary">
             <i class="bi bi-arrow-right"></i> Liste des Etudiants
            </a>
       
        <div class="card mb-4 col-md-6 offset-3">
            <div class="card-header bg-primary text-white">
                 Formulaire d'Inscription à la classe : <?= htmlspecialchars($_GET['modifEtu']) ?>
            </div>

            <div class="card-body">
                <form method="POST" action="http://localhost/projet_examen/traitements/action.php">
                    
                   
                    
                    
                    <input type="hidden" name="action" value="<?= "inscrire" ?>">
                        
                    

                    
                    <div class="mb-3">
                        <label class="form-label">Prénom</label>
                        <input class="form-control" name="prenom" >
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nom</label>
                        <input class="form-control" name="nom" >
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Adresse</label>
                        <input class="form-control" name="adresse" >
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Téléphone</label>
                        <input class="form-control" name="tel" >
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nom de la Classe</label>
                        <input class="form-control" name="codeClasse" value="<?= htmlspecialchars($_GET['modifEtu'] ?? '') ?>" readonly >
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Niveau</label>
                        <input class="form-control" name="nomNiveau" value="<?= $niveau_choisi ?>" readonly >
                    </div>

                    <input type="hidden" name="codeClasse" value="<?= $_GET['modifEtu'] ?>">
                    <input type="hidden" name="nomNiveau" value="<?= $_GET['niv'] ?>">

                    
                    <button type="submit" class="btn btn-success" name="ajoutEtu">
                        Inscrire
                    </button>

                    <button type="reset" class="btn btn-danger">
                        Reset
                    </button>

                </form>
            </div>
        </div>
            
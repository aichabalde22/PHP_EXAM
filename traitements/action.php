<?php
include "requete.php";

if (isset($_POST["ajoutniv"])){
    $nom_niveau=$_POST["nom_niveau"];
   try{
        ajoutniveau($nom_niveau);
        header("Location: ../index.php?page=indexNiveau");
    }catch(Exception $e){
        header("Location: ../index.php?page=indexNiveau&error=1");
    }
}

if (isset($_POST["ajoutClas"])){
    $code_classe=$_POST["code_classe"];
    $nomNiveau=$_POST["nomNiveau"];
    try{
        ajouterClasse($code_classe,$nomNiveau);
        header("Location: ../index.php?page=ajouterClasse");
    }catch(Exception $e){
        header("Location: ../index.php?page=ajouterClasse&error=1");

    }
}


if (isset($_GET['supprimer'])){
    $niveau_retour = isset($_GET['niv']) ? $_GET['niv'] : "";
    if(deleteClasse($_GET['supprimer'])){
        header("location: http://localhost/projet_examen/?page=listerClasse&niv=" . $niveau_retour);
    }
}

if (isset($_POST["modifCla"])) {
    $nouveau_code = $_POST["code_classe"];
    $ancien_code = $_POST["ancien_code_classe"]; // Assure-toi d'avoir ce champ hidden dans ton form
    $niveau = $_POST["nomNiveau"];
    
    if (modifClasse($nouveau_code, $ancien_code)) {
        header("Location: ../index.php?page=listerClasse&niv=" . $_POST['nomNiveau']);
        exit();
    }
}

if (isset($_POST["ajoutEtu"])) {
//elle permet de recuperer toutes valeurs saisies dans le formulaire d'ajout lors de la soumission
    extract($_POST); 

    // génération du matricule personnalisé
    $matricule = genererMatricule($prenom, $nom, $codeClasse, $nomNiveau);

    // Insertion en base
    $sql = "INSERT INTO etudiant (matricule, prenom, nom,adresse,tel, codeClasse,nomNiveau) VALUES (?, ?, ?, ?,?,?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$matricule, $prenom, $nom,$adresse,$tel, $codeClasse,$nomNiveau]);

  
    header("Location: ../index.php?page=listerEtudiant&modifEtu=" . $codeClasse . "&niv=" . $nomNiveau);
    exit();
    
    
}
if (isset($_GET['Suppmatricule'])) {
    $matricule = $_GET['Suppmatricule'];
    $codeClasse = $_GET['codeClasse']; // Récupéré depuis le lien
    $nomNiveau = $_GET['niv'];         // Récupéré depuis le lien

    if (deleteEtudiant($matricule)) {
        header("Location: ../index.php?page=listerEtudiant&modifEtu=" . $codeClasse . "&niv=" . $nomNiveau);
        exit();
    }
}


if (isset($_POST["modifEtudiant"])) {
    $matricule = $_POST["matricule"];
    $prenom = $_POST["prenom"];
    $nom = $_POST["nom"];
    $adresse = $_POST["adresse"];
    $tel = $_POST["tel"];
    $codeClasse = $_POST["codeClasse"]; 
    $nomNiveau = $_POST["nomNiveau"];  

    if (modifEtudiant($matricule, $prenom, $nom, $adresse, $tel, $codeClasse, $nomNiveau)) {
        // Redirection vers la liste avec les bons paramètres
        header("Location: ../index.php?page=listerEtudiant&modifEtu=" . $codeClasse . "&niv=" . $nomNiveau);
        exit();
    }
}

if (isset($_POST['ajoutModule'])) {
    $nom = $_POST['nom'];
    $codeClasse = $_POST['codeClasse'];
    $niv = $_GET['niv'] ?? $_POST['niv'] ?? ''; // Pour la redirection

    if ($_POST['action'] == "modifier") {
        // CAS MODIFICATION
        $id = $_POST['id_module'];
        // ATTENTION : vérifie bien l'ordre des paramètres (ID puis NOM ou l'inverse)
        modifModule($id, $nom); 
    } else {
        // CAS AJOUT
        addModule($nom, $codeClasse);
    }

    // Redirection vers la liste pour voir le changement
    header("Location: ../index.php?page=indexModule&modifEtu=" . $codeClasse . "&niv=" . $niv);
    exit();
}

if (isset($_POST["modifmod"])) {
    $id_module = $_POST["id_module"];
    $nom = $_POST["nom"];
    

    if (modifModule(  $id_module,$nom)) {
        // Redirection vers la liste avec les bons paramètres
        header("Location: index.php?page=indexModule&modifEtu=" . $codeClasse . "&niv=" . $nomNiveau);
        exit();
    }
}
if (isset($_GET['suppmod'])) {
    $id = $_GET['suppmod'];
    $codeClasse = $_GET['modifEtu'] ?? '';
    $niv = $_GET['niv'] ?? '';

    // Appel de la fonction de suppression
    if (deleteModule($id)) {
        // Redirection vers la même page pour voir le module disparaître
        header("Location: ../index.php?page=indexModule&modifEtu=" . $codeClasse . "&niv=" . $niv);
        exit();
    } else {
        echo "Erreur lors de la suppression du module.";
    }
}

// --- AJOUT / MODIF MODULE AVEC ANTI-DOUBLON ---
if (isset($_POST['ajoutModule'])) {
    $nom = trim($_POST['nom']);
    $codeClasse = $_POST['codeClasse'];
    $niv = $_POST['nomNiveau'] ?? $_GET['niv'] ?? '';
    
    if ($_POST['action'] == "ajouter") {
        if (moduleExisteDeja($nom, $codeClasse)) {
            header("Location: ../index.php?page=indexModule&modifEtu=$codeClasse&niv=$niv&error=doublon");
            exit();
        }
        addModule($nom, $codeClasse);
    } else {
        modifModule($_POST['id_module'], $nom);
    }
    header("Location: ../index.php?page=indexModule&modifEtu=$codeClasse&niv=$niv");
}

// --- C2 & C3. ENREGISTRER ÉVALUATION ---
if (isset($_POST['ajoutNote'])) {
    $sql = "INSERT INTO evaluation (matricule_etudiant, id_module, type_evaluation, note) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['mat'], $_POST['mod'], $_POST['type'], $_POST['note']]);
    header("Location: ../index.php?page=bulletin&mat=" . $_POST['mat']);
}


// Vérifiez que le nom ici est IDENTIQUE au 'name' du bouton
if (isset($_POST['saveNote'])) {
    $matricule = $_POST['matricule'];
    $id_module = $_POST['id_module'];
    $type_ev = $_POST['typeEva'];
    $note = $_POST['note'];

    // Appel de la fonction pour insérer en base (Question C2)
    $resultat = addEvaluation($matricule, $id_module, $type_ev, $note);

    if ($resultat) {
        // Redirection vers le dashboard pour voir la moyenne se mettre à jour
        header("Location: ../index.php?page=dashboard&success=note_ajoutee");
    } else {
        // En cas d'échec (ex: matricule inexistant)
        header("Location: ../index.php?page=gestionEvaluations&error=sql");
    }
    exit();
}










?>
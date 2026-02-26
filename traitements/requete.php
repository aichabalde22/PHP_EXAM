<?php
include "db.php";

//requete pour recuperer les niveaux
function listerNiveau(){
    global $pdo;
    $r=$pdo->query("select * from niveau");
    return $r->fetchAll();
}

function ajoutniveau($nom_niveau){
    global $pdo;
    $r=$pdo->prepare("insert into niveau (nom_niveau) values (?)");
    $exe=$r->execute([$nom_niveau]);
    return $exe;
}

//j'essaie de recuperer les classes par niveau
function listerClasseParNiveau($nom) {
    global $pdo;
    // On sélectionne tout de la table classe là où le niveau correspond
    $sql = "SELECT * FROM classe WHERE nomNiveau = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom]);
    return $stmt->fetchAll();
}
function ajouterClasse($code_classe,$nomNiveau){
    global $pdo;
    $r=$pdo->prepare("insert into classe (code_classe, nomNiveau) values (?,?)");
    $exe=$r->execute([$code_classe,$nomNiveau]);
    return $exe;
}

function deleteClasse($code_classe){
    global $pdo;
    $stmt=$pdo->prepare("delete from classe where code_classe=?");
    return $stmt->execute([$code_classe]);
}


function modifClasse($nouveau_code, $ancien_code) {
    global $pdo;
    try {
        // on met à jour les étudiants pour qu'ils ne bloquent plus la modif
        $stmtEtu = $pdo->prepare("UPDATE etudiant SET codeClasse = ? WHERE codeClasse = ?");
        $stmtEtu->execute([$nouveau_code, $ancien_code]);

        // maintenant je peut modifier la classe parente
        $stmtCla = $pdo->prepare("UPDATE classe SET code_classe = ? WHERE code_classe = ?");
        return $stmtCla->execute([$nouveau_code, $ancien_code]);
        
    } catch (PDOException $e) {
        // affiche l'erreur précise si ça échoue encore
        die("Erreur SQL : " . $e->getMessage());
    }
}
function getClasseByCode($code) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM classe WHERE code_classe = ?");
    $stmt->execute([$code]);
    return $stmt->fetch(); // je recupere une seule ligne (code_classe)
}

function genererMatricule($prenom, $nom, $nomClasse, $nomNiveau) {
    global $pdo;

    // abréviation du niveau (ex: LICENCE 1 -> L1)
    // je prend la 1ère lettre et le dernier caractère (souvent le chiffre)
    $abrNiveau = substr($nomNiveau, 0, 1) . substr($nomNiveau, -1);

    // j'initiales en minuscule (ex: Jean Drame -> jd)
    $initiales = strtolower(substr($prenom, 0, 1) . substr($nom, 0, 1));

    // année actuelle
    $annee = date("Y");

    // je écupére le prochain numéro 
    // On compte combien d'étudiants sont déjà inscrits cette année
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM etudiant WHERE matricule LIKE ?");
    $stmt->execute(["%_$annee" . "_%"]);
    $nbInscrits = $stmt->fetchColumn();
    $compteur = $nbInscrits + 1;

    // je concatene : L1 + GL + jd + _ + 2026 + _ + 1
    return $abrNiveau . $nomClasse . $initiales . "_" . $annee . "_" . $compteur;
}

function ajouterEtudiant($prenom, $nom, $adresse,$tel,$codeClasse,$nomNiveau){
    global $pdo;
    $stmt=$pdo->prepare("insert into etudiant(prenom,nom,adresse,tel,codeClasse,nomNiveau) VALUES (?,?,?,?,?,?)");
    return $stmt->execute([$prenom,$nom,$adresse,$tel,$codeClasse,$nomNiveau]);
    
}
function listerEtudiantParClasse($codeClasse,$nomNiveau) {
    global $pdo;
    
    // On sélectionne tout de la table etudiant là où la classe correspond
    $sql = "SELECT * FROM etudiant WHERE codeClasse= ? and nomNiveau = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$codeClasse,$nomNiveau]);
    return $stmt->fetchAll();
}
function deleteEtudiant($matricule){
    global $pdo;
    $stmt=$pdo->prepare("delete from etudiant where matricule=?");
    return $stmt->execute([$matricule]);
}

function modifEtudiant($matricule, $prenom, $nom, $adresse, $tel, $codeClasse, $nomNiveau) {
    global $pdo;
    //  j'ajoute le WHERE matricule = ? pour cibler le bon étudiant
    $sql = "UPDATE etudiant SET prenom=?, nom=?, adresse=?, tel=?, codeClasse=?, nomNiveau=? WHERE matricule=?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$prenom, $nom, $adresse, $tel, $codeClasse, $nomNiveau, $matricule]);
}
function getEtuByMatricule($matricule){
    global $pdo;
    $stmt=$pdo->prepare("select * from etudiant where matricule=?");
    $stmt->execute([$matricule]);
    return $stmt->fetch();
}

function listerModuleParClasse($codeClasse) {
    global $pdo;
    // On cherche les modules qui ont le codeClasse correspondant
    $sql = "SELECT * FROM module WHERE codeClasse = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$codeClasse]);
    return $stmt->fetchAll();
}
function addModule($nom,$codeClasse){
    global $pdo;
    $stmt=$pdo->prepare("insert into module(nom,codeClasse) VALUES (?,?)");
    return $stmt->execute([$nom,$codeClasse]);
    
}

function modifModule($id_module, $nom) {
    global $pdo;
    // L'ordre des "?" doit correspondre à l'ordre dans [ ]
    $sql = "UPDATE module SET nom = ? WHERE id_module = ?";
    $stmt = $pdo->prepare($sql);
    // On met d'abord le NOM (1er ?) puis l'ID (2ème ?)
    return $stmt->execute([$nom, $id_module]);
}
function getModById($id_module){
    global $pdo;
    $stmt=$pdo->prepare("select * from module where id_module=?");
    $stmt->execute([$id_module]);
    return $stmt->fetch();
}
function deleteModule($id_module) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM module WHERE id_module = ?");
    return $stmt->execute([$id_module]);
}


// --- GESTION DES DOUBLONS (Module) ---
function moduleExisteDeja($nom, $codeClasse) {
    global $pdo;
    $sql = "SELECT COUNT(*) FROM module WHERE LOWER(nom) = LOWER(?) AND codeClasse = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $codeClasse]);
    return $stmt->fetchColumn() > 0;
}

// --- B3 & B4. MEILLEURS ÉTUDIANTS ---
function getMeilleurEtudiant($scope, $valeur) {
    global $pdo;
    $condition = ($scope == 'classe') ? "e.codeClasse = ?" : "c.nomNiveau = ?";
    $sql = "SELECT e.*, AVG(ev.note) as moyenne 
            FROM etudiant e 
            JOIN evaluation ev ON e.matricule = ev.matricule_etudiant
            JOIN classe c ON e.codeClasse = c.code_classe
            WHERE $condition 
            GROUP BY e.matricule ORDER BY moyenne DESC LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$valeur]);
    return $stmt->fetch();
}

// --- B5. ÉTUDIANTS AU-DESSUS DE LA MOYENNE CLASSE ---
function getEtudiantsPerformants($codeClasse) {
    global $pdo;
    $sql = "SELECT e.*, AVG(ev.note) as moy FROM etudiant e
            JOIN evaluation ev ON e.matricule = ev.matricule_etudiant
            WHERE e.codeClasse = ? GROUP BY e.matricule
            HAVING moy > (SELECT AVG(note) FROM evaluation ev2 
                          JOIN etudiant e2 ON ev2.matricule_etudiant = e2.matricule 
                          WHERE e2.codeClasse = ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$codeClasse, $codeClasse]);
    return $stmt->fetchAll();
}

// --- D1 & D2. CALCUL DES MOYENNES (Exclure TP) ---
function calculerMoyenne($matricule) {
    global $pdo;
    // Exclusion des TP selon l'énoncé [cite: 35]
    $sql = "SELECT AVG(note) FROM evaluation WHERE matricule_etudiant = ? AND type_evaluation != 'TP'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$matricule]);
    return round($stmt->fetchColumn(), 2);
}

// --- E. TABLEAU DE BORD (Statistiques) ---
// Dans traitements/requete.php
function getStatsGlobales() {
    global $pdo;
    $res = [];
    $res['nb_classes'] = $pdo->query("SELECT COUNT(*) FROM classe")->fetchColumn(); 
    $res['nb_etudiants'] = $pdo->query("SELECT COUNT(*) FROM etudiant")->fetchColumn(); 
    return $res;
}
// --- B3. Meilleur étudiant d'une classe ---
function getMeilleurEtudiantClasse($codeClasse) {
    global $pdo;
    $sql = "SELECT e.*, AVG(ev.note) as moyenne 
            FROM etudiant e 
            JOIN evaluation ev ON e.matricule = ev.matricule_etudiant
            WHERE e.codeClasse = ? 
            GROUP BY e.matricule 
            ORDER BY moyenne DESC LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$codeClasse]);
    return $stmt->fetch();
}

// --- D1. Calculer la moyenne d'un étudiant (Exclure les TP) ---
//
function calculerMoyenneEtudiant($matricule) {
    global $pdo;
    try {
        // L'énoncé demande d'exclure les TP
        // On utilise 'typeEva' car c'est le nom dans votre table d'après votre fonction addEvaluation
        $sql = "SELECT AVG(note) as moyenne FROM evaluation 
                WHERE matricule = ? AND typeEva != 'TP' AND typeEva IS NOT NULL";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$matricule]);
        $res = $stmt->fetch();
        return $res['moyenne'] ? round($res['moyenne'], 2) : 0;
    } catch (PDOException $e) {
        return 0;
    }
}

// --- E2. Statistiques (Nombre de classes, étudiants) ---

// B3. Meilleur étudiant d'une classe [cite: 20]


// B4. Meilleur étudiant d'un niveau [cite: 21]
function getMeilleurEtudiantNiveau($nomNiveau) {
    global $pdo;
    $sql = "SELECT e.*, AVG(ev.note) as moyenne 
            FROM etudiant e 
            JOIN evaluation ev ON e.matricule = ev.matricule_etudiant
            JOIN classe c ON e.codeClasse = c.code_classe
            WHERE c.nomNiveau = ? 
            GROUP BY e.matricule 
            ORDER BY moyenne DESC LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nomNiveau]);
    return $stmt->fetch();
}

// B5. Étudiants dont la moyenne > moyenne de la classe [cite: 22]
function getEtudiantsAuDessusMoyenneClasse($codeClasse) {
    global $pdo;
    $sql = "SELECT e.*, AVG(ev.note) as moy_etu
            FROM etudiant e
            JOIN evaluation ev ON e.matricule = ev.matricule_etudiant
            WHERE e.codeClasse = ?
            GROUP BY e.matricule
            HAVING moy_etu > (
                SELECT AVG(note) FROM evaluation ev2 
                JOIN etudiant e2 ON ev2.matricule_etudiant = e2.matricule 
                WHERE e2.codeClasse = ?
            )";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$codeClasse, $codeClasse]);
    return $stmt->fetchAll();
}
function getAllEtudiants() {
    global $pdo;
    $sql = "SELECT * FROM etudiant";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}
// Modifier une évaluation (C2)
function updateEvaluation($matricule, $id_module, $type, $nouvelleNote) {
    global $pdo;
    $sql = "UPDATE evaluation SET note = ? 
            WHERE matricule = ? AND id_module = ? AND type_evaluation = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$nouvelleNote, $matricule, $id_module, $type]);
}

// Supprimer une évaluation (C2)
function deleteEvaluation($matricule, $id_module, $type) {
    global $pdo;
    $sql = "DELETE FROM evaluation 
            WHERE matricule = ? AND id_module = ? AND type_evaluation = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$matricule, $id_module, $type]);
}

function addEvaluation($mat, $mod, $type, $note) {
    global $pdo;
    try {
        // L'énoncé demande d'enregistrer les évaluations (C2 [cite: 1, 25])
        // Vérifiez si votre colonne s'appelle 'matricule' ou 'matricule_etudiant'
        $sql = "INSERT INTO evaluation (matricule, idModule, typeEva, note) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$mat, $mod, $type, $note]);
    } catch (PDOException $e) {
        return false;
    }
}

function getAllModules() {
    global $pdo;
    try {
        $sql = "SELECT id_module, nom FROM module ORDER BY nom ASC";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // En cas d'erreur, on retourne un tableau vide pour ne pas bloquer l'affichage
        return [];
    }
}












?>
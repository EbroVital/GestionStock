<?php 

# sécurité !!

function verifyInput($var){
    $var = trim($var);
    $var = strip_tags($var);
    $var = htmlspecialchars($var);
    return $var;
}


# fonction pour les utilisateurs 

function addUser($nom,$email,$password,$role){

    if(require("connexion.php")){
        $sql = $connexion->prepare("INSERT INTO utilisateurs (nom,email,mdp,role) VALUES (:nom, :email, :mdp, :role)");

        $sql->bindValue(':nom', $nom);
        $sql->bindValue(':email', $email);
        $sql->bindValue(':mdp', $password);
        $sql->bindValue(':role', $role);

        $sql->execute();

        $sql->closeCursor();
    }
}

function deleteUser($id){
    if(require("connexion.php")){

        $sql = $connexion->prepare("DELETE * FROM utilisateurs WHERE id = ? ");

        $sql->execute(array($id));

        $sql->closeCursor();
    }
}

function verifyEmail($email){
    if(require("connexion.php")){

        $req = $connexion->prepare('SELECT * FROM stock.utilisateurs WHERE email = :email');
        $req->bindvalue(':email', $email);
        $req->execute();
        $resultat = $req->fetch();
    }
    return $resultat;
}

function ConnectUser($email){
    if(require("connexion.php")){
        $requete = $connexion->prepare('SELECT * FROM stock.utilisateurs WHERE email = :email');
        $requete->execute(array('email'=>$email));
        $result = $requete->fetch();
    }
    return $result;
}


# fonctions pour les categories 

function addCategory($libelle){
    if(require("connexion.php")){
        $sql = $connexion->prepare("INSERT INTO categories (libelle) VALUES (:libelle)");

        $sql->bindValue(':libelle', $libelle);
        $sql->execute();

        $sql->closeCursor();
    }
}

function getCat($id){

    if (require("connexion.php")){
        $req = $connexion->prepare("SELECT * FROM categories WHERE idCat = ? ");

        $req->execute(array($id));

        if ($req->rowCount() == 1) {
            $data = $req->fetchAll(PDO::FETCH_OBJ);
            return $data;
        } 
        else{
            return false;
        }

        $req->closeCursor();
    }
}

function updateCategory($nom,$idCat){
    if(require("connexion.php")){
        $sql = $connexion->prepare("UPDATE categories SET nom = :nom WHERE idCat = :id ");

        $sql->bindValue(':nom', $nom);
        $sql->bindValue(':idCat', $idCat);
        $sql->execute();

        $sql->closeCursor();
    }
}

function deleteCategory($idCat){
    if(require("connexion.php")){

        $sql = $connexion->prepare("DELETE * FROM categories WHERE idCat = ? ");

        $sql->execute(array($idCat));

        $sql->closeCursor();
    }
}

function showCategory(){
    if(require("connexion.php")){

        $sql = $connexion->prepare("SELECT * FROM categories ORDER BY  id DESC");
        $sql->execute();
        $data = $sql->fetchAll(PDO::FETCH_OBJ);
        return $data;
        $sql->closeCursor();
    }
}

# fonctions pour les produits 

function addProduct($nom, $categorie_id, $quantite, $prix){

    if(require("connexion.php")){

        $sql = $connexion->prepare("INSERT INTO produits (nom, categorie_id, quantite, prix) VALUES ($nom, $categorie_id, $quantite, $prix)");

        $sql->execute(array($nom, $categorie_id, $quantite, $prix));

        $sql->closeCursor();
    }
}

function updateProduct($nom, $categorie_id, $quantite, $prix){
    if(require("connexion.php")){

        $sql = $connexion->prepare("UPDATE produits SET nom = $nom , categorie_id = $categorie_id , quantite = $quantite, prix = $prix");

        $sql->execute(array($id));

        $sql->closeCursor();
    }
}

function deleteProduct($id){
    if(require("connexion.php")){

        $sql = $connexion->prepare("DELETE * FROM produits WHERE id = ? ");

        $sql->execute(array($id));

        $sql->closeCursor();
    }
}

function showProduct(){
    if(require("connexion.php")){

        $sql = $connexion->prepare("SELECT * FROM produits ORDER BY  id DESC");
        $sql->execute();
        $data = $sql->fetchAll(PDO::FETCH_OBJ);
        return $data;
        $sql->closeCursor();
    }
}

// fonction pour creer l'année de façon automatique
function newYear(){

    $currentYear = date('Y');
    
    if(require("connexion.php")){

        $requete = $connexion->prepare("SELECT * FROM stock.annee WHERE libelle = $currentYear");
        $requete->execute();
        $result = $requete->fetch();

        if(!$result){

            $new = $connexion->prepare("INSERT INTO stock.annee(libelle) VALUES (:libelle)");
            $new->bindValue(":libelle", $currentYear);
            $new->execute();

            exit;

        }

    }
}


?>
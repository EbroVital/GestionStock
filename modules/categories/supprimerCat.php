<?php 

    session_start();
    require '../../config/connexion.php';

    if (!isset($_SESSION['email']) || empty($_SESSION['email'])) {
        header('Location:listCat.php');
    }
    elseif (!isset($_GET['Categorie']) || empty($_GET['Categorie']) || !is_numeric  ($_GET['Categorie'])) {
      header('Location: listCat.php');
    }
    else {

        $id = $_GET['Categorie'];
        $requete = "DELETE FROM categories WHERE idCat = :id";
        $stmt = $connexion->prepare($requete);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        if($stmt){
            header('Location: listCat.php?message=CategoryDeleted');

        }

    }

?>
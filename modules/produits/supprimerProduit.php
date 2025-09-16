<?php 

    session_start();
    require "../../config/connexion.php";

    if (!isset($_SESSION['email']) || empty($_SESSION['email'])) {
        header('Location:../../index.php');
    }
    elseif (!isset($_GET['Produit']) || empty($_GET['Produit']) || !is_numeric($_GET['Produit'])) {
      header('Location: listProduit.php');
    }
    else {

        $id = $_GET['Produit'];
        $requete = "DELETE FROM produits WHERE id = :id";
        $stmt = $connexion->prepare($requete);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        if($stmt){
            header('Location: listProduit.php?message=productDeleted');
            
        } 

    }


?>
<?php 

    session_start();
    require '../../config/connexion.php';

    if (!isset($_SESSION['email']) || empty($_SESSION['email'])) {
        header('Location:dashboard.php');
    }
    elseif (!isset($_GET['user']) || empty($_GET['user']) || !is_numeric($_GET['user'])) {
      header('Location: listUser.php');
    }
    else {

        $id = $_GET['user'];

        if(isset($_SESSION['userId']) && $_SESSION['userId'] == $id){

            $requete = "DELETE FROM utilisateurs WHERE id = :id";
            $stmt = $connexion->prepare($requete);
            $stmt->bindValue(':id', $id);
            $stmt->execute();

            if($stmt){
                header('Location: listUser.php?message=userDeleted');
            } else{
                header('Location: listUser.php?message=erreurUserDeleted');
            }

        }

    }







?>
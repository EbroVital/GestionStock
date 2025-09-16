<?php 
    session_start();

    require("../../config/connexion.php");
    require "../../include/check_role.php";

    if (!isAdmin()) {
        echo "🚫 Accès réservé à l'admin.";
        exit;
    }

    if (!isset($_SESSION['email']) || empty($_SESSION['email'])) {
        header('Location:../../index.php');
    }
    elseif (!isset($_GET['Produit']) || empty($_GET['Produit']) || !is_numeric($_GET['Produit'])) {
      header('Location: listProduit.php');
    }
    else {

        $id = $_GET['Produit'];

        $requete = $connexion->prepare("SELECT * FROM produits WHERE id = :id ");
        $requete->bindValue(":id", $id);
        $requete->execute();

        $produit = $requete->fetch();
        
        $category = $connexion->query("SELECT * FROM categories");
        $categorie = $category->fetchAll();
        

    }


      # modification du produit

      if(isset($_POST['valider'])){

        if(!empty($_POST['nom']) && !empty($_POST['price']) && !empty($_POST['desc']) && !empty($_POST['category'])){

            $nom = verifyInput($_POST['nom']);
            $prix = verifyInput($_POST['price']);
            $quantite = verifyInput($_POST['qte']);
            $category = verifyInput($_POST['category']);


            $sql = $connexion->prepare("UPDATE produits SET nom =:nom , categorie_id =:category, quantite =: quantite, prix =:price WHERE id =:id");

            $sql->bindValue(':nom', $nom);
            $sql->bindValue(':categorie_id', $category, PDO::PARAM_INT);
            $sql->bindValue(':prix', $price);
            $sql->bindValue(':id', $id);
            $sql->execute();

            if( $sql->rowCount() > 0 ){
                header('Location: listProduit.php?message=ProductUpdated');
            } else {
                $msg = "Erreur survenue lors de la modification du produit";
            }

        } else {
            $msg = "Tous les champs sont réquis !";
        }
      }


?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Editer un produit</title>

    <!-- Custom fonts for this template-->
    <link href="../../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="../../css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include('../../include/sidebar.php'); ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include('../../include/header.php'); ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Editer un produit</h1>
    
                        <div class="form-actions">
                            <a href="listProduit.php" class="btn btn-primary"> 
                            &#65513; Retour
                            </a>
                        </div>

                    </div>

                    <?php 
                        if(isset($msg)){
                             echo '<div class="alert alert-info text-center" role="alert">';
                             echo $msg;
                            echo '</div>';
                         }
                    ?>
                    
                    <!-- Content Row -->
                    <div class="container">

                        <form action="editerProduit.php" method="post" class="user">

                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <label for="">Nom du produit:</label>
                                        <input type="text" name="nom" class="form-control form-control" placeholder="nom du produit" value="<?php echo $produit['nom'] ;?>">
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                    <label for="">Prix du produit:</label>
                                        <input type="text" class="form-control form-control" id="exampleFirstName"
                                        placeholder="prix du produit" name="prix" value="<?php echo $produit['prix'] ;?>">
                                    </div> 
                                </div>  

                                <div class="col">
                                    <div class="form-group">
                                        <label for="">Quantité du produit:</label>
                                        <input type="text" class="form-control form-control" id="exampleFirstName"
                                            placeholder="quantité du produit" name="qte" value="<?php echo $produit['quantite'] ;?>">
                                    </div>
                                </div>
                            </div>    
                            
                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                    <label for="">Catégorie du produit:</label>
                                        <select class="form-control" name="category">

                                            <option>Choisir une catégorie</option>
                                            
                                            <?php

                                                $category = $connexion->query("SELECT * FROM categories");
                                                $categorie = $category->fetchAll();

                                                foreach($categorie as $cat){
                                                    
                                                    if($produit['category'] == $cat['idCat']){
                                                        echo '<option selected="selected" value="' . $cat['idCat'] . '">' . $cat['nom'] . '</option>';
                                                    } else {
                                                        echo '<option value="' . $cat['idCat'] . '">' . $cat['nom'] . '</option>';
                                                    }
                                                    
                                                }

                                            ?>    

                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group"></div>

                            <div class="form-group">
                                <input type="submit" class="btn btn-primary  btn-block" name="valider" value="Modifier">
                            </div>

                        </form>  

                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Tous droits réservé</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Voulez-vous quittez l'application</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    Cliquez sur "Quitter" en dessous si vous voulez quittez votre session , Ou sur "Annuler" pour rester actif .
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Annuler</button>
                    <a class="btn btn-primary" href="../../deconnexion.php">Quitter</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="../../vendor/jquery/jquery.min.js"></script>
    <script src="../../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../../vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../../js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="../../vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="../../js/demo/chart-area-demo.js"></script>
    <script src="../../js/demo/chart-pie-demo.js"></script>

</body>

</html>

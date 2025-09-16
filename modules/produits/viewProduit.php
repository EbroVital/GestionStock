<?php 
    session_start();

    require("../../config/fonctions.php");
    require "../../config/connexion.php";
    require_once ("../../include/check_role.php");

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

        // Récupération des informations du produit
        $id = verifyInput($_GET['Produit']);

        $req = $connexion->prepare("SELECT produits.nom, produits.quantite, produits.prix,  categories.nom AS category FROM produits INNER JOIN categories ON produits.categorie_id = categories.idCat WHERE produits.id = :id");
        $req->bindValue(":id", $id);
        $req->execute();
        $produit = $req->fetch(PDO::FETCH_OBJ);

        // var_dump($produit);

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

    <title>Voir un produit</title>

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
                        <h1 class="h3 mb-0 text-gray-800">Voir le produit </h1>
    
                        <div class="form-actions">
                            <a href="listProduit.php" class="btn btn-primary"> 
                            &#65513; Retour
                            </a>
                        </div>

                    </div>

                    
                    
                    
                    <!-- Content Row -->
                    <div class="container">
                       
                        <div class="col mb-4">
                            <div class="card h-100">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">

                                            <div class="form-group">
                                                <strong> Nom : </strong>
                                                <?= $produit->nom ;?>
                                            </div>
                                            <div class="form-group">
                                                <strong> Quantité : </strong>
                                                <?= $produit->quantite ;?>
                                            </div> 
                                            <div class="form-group">
                                                <strong> Prix : </strong>
                                                
                                                <?= $produit->prix; ?> FCFA
                                                
                                            </div> 

                                            <div class="form-group">
                                                <strong> Catégorie : </strong>
                                                <?= $produit->category ;?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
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

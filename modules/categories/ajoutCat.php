<?php 
    session_start();
    require "../../config/fonctions.php";
    require "../../include/check_role.php" ;
    require("../../config/connexion.php");

    if (!isAdmin()) {
        header("Location : 404.php");
        exit;
    }
    

    if (!isset($_SESSION['email']) || empty($_SESSION['email'])) {
        header('Location:listCat.php');
    }

    // recuperer l'identifiant de l'année en cours
    $currentYear = date('Y');
    $requete = $connexion->prepare("SELECT idYear FROM stock.annee WHERE libelle = $currentYear");
    $requete->execute();
    $year = $requete->fetch(PDO::FETCH_OBJ);


    if(isset($_POST['valider'])){
        if(empty($_POST['nom']) && empty($_POST['year'])){
            $msg = "Ce champ est réquis !";
        } else {

            $libelle = verifyInput($_POST['nom']);
            $annee_id = verifyInput($_POST['year']);
            
            $sql = $connexion->prepare("INSERT INTO categories (libelle, annee_id) VALUES (:libelle, :annee_id)");

            $sql->bindValue(':libelle', $libelle);
            $sql->bindValue(':annee_id', $annee_id);
            $sql->execute();


            if($sql){
                header('Location: listCat.php?message=categoryAdded');
            } else {
                $msg = "Une erreur s'est produit lors de l'enregistrement";
            }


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

    <title>Ajouter une catégorie</title>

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
          <?php include "../../include/sidebar.php"; ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                    <?php include "../../include/header.php"; ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Ajouter une catégorie</h1>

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

                        <form action="ajoutCat.php" method="post" class="user">

                            <div class="form-group">
                                <input type="text" class="form-control form-control" id="exampleFirstName"
                                 placeholder="le nom de la catégorie" name="nom">
                            </div> 

                            <div class="form-group">
                                    <input type="hidden" name="year" value="<?= $year->idYear; ?>">
                                </div>

                            <div class="form-group">
                                <input type="submit" class="btn btn-primary btn-block" name="valider" value="Enregistrer">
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
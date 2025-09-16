<?php 
    session_start();
    require("../../config/connexion.php");
    require_once ("../../include/check_role.php");
    // require "fonctions.php";
    if (!isAdmin()) {
        header("Location : 404.php");
        exit;
    }

    $sql = $connexion->prepare("SELECT * FROM categories ORDER BY idCat DESC");
    $sql->execute();
    $res = $sql->fetchAll(PDO::FETCH_OBJ);

?>



<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Liste des catégories</title>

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
                <?php include('../../include/header.php'); ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Liste des catégories</h1>

                    </div>

                                <?php 

                                    $message = isset($_GET['message']) ? $_GET['message'] : '';

                                    if($message == "CategoryUpdated"){
                                      echo  '<div class="alert alert-success alert-dismissible text-center" role="alert">';
                                        echo '<button type="button" class="close" data-dismiss="alert" aria-label="Close">';
                                         echo '<span aria-hidden="true">&times;</span>
                                            </button>';
                                            echo "catégorie modifiée avec succès";
                                        echo '</div>';
                                    }

                                    elseif($message == "CategoryDeleted"){
                                        echo  '<div class="alert alert-success alert-dismissible text-center" role="alert">';
                                          echo '<button type="button" class="close" data-dismiss="alert" aria-label="Close">';
                                           echo '<span aria-hidden="true">&times;</span>
                                              </button>';
                                              echo "Catégorie supprimée avec succès ";
                                          echo '</div>';
                                      }

                                      elseif($message == "categoryAdded"){
                                        echo  '<div class="alert alert-success alert-dismissible text-center" role="alert">';
                                          echo '<button type="button" class="close" data-dismiss="alert" aria-label="Close">';
                                           echo '<span aria-hidden="true">&times;</span>
                                              </button>';
                                              echo "Catégorie ajoutée avec succès ";
                                          echo '</div>';
                                      }

                                ?>

                                



                    <!-- Content Row -->
                    <div class="row">
                        <div class="col-lg-12 mb-4">
                            <div class="card">
                                <div class="table-responsive">
                                    <table class="table align-items-center table-flush">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>#</th>
                                                <th>Libellé</th>
                                                <th class="text-center" colspan="2">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach($res as $categorie): ?>  
                                            <tr>
                                                <td> <?= $categorie->idCat; ?> </td>
                                                <td><?= strtoupper($categorie->libelle); ?></td>
                                                <td class="text-center">
                                                    <a href="editerCat.php?Categorie=<?= $categorie->idCat ?>">
                                                        <button type="button" class="btn btn-primary mb-1">Modifier</button>
                                                    </a>
                                                </td>
                                                <td class="text-center">
                                                    <!-- <form method="post" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');"> -->
                                                        <a href="supprimerCat.php?Categorie=<?= $categorie->idCat ?>">
                                                            <button type="button" class="btn btn-danger mb-1">Supprimer</button>
                                                        </a>    
                                                    <!-- </form>     -->
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="card-footer"></div>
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

    <!-- Delete Modal -->
    <!-- <div class="modal fade" id="DeleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Voulez-vous supprimez cette catégorie ? </h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    Cliquez sur "Supprimer" en dessous si vous voulez supprimez cette catégorie, Ou sur "Annuler" pour annuler l'action .
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Annuler</button>
                    <a class="btn btn-danger" href="supprimerCat.php?Categorie=<?= $categorie->idCat ?>">Supprimer</a>
                </div>
            </div>
        </div>
    </div> -->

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
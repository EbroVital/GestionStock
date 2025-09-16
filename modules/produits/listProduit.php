<?php 
    session_start();
    require("../../config/connexion.php");
    require("../../include/check_role.php");
  
    $search = $_GET['search'] ?? '';

    if (!empty($search)) {
        $sql = $connexion->prepare("SELECT * FROM produits JOIN categories ON produits.categorie_id = categories.idCat WHERE nom LIKE :search ORDER BY id");
        $sql->execute([':search' => "%$search%"]);
    } else{
        $sql = $connexion->prepare("SELECT * FROM produits JOIN categories ON produits.categorie_id = categories.idCat ORDER BY id DESC");
        $sql->execute();
    }

    $res = $sql->fetchAll(PDO::FETCH_OBJ);
    // var_dump($res);

?>



<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Liste des produits</title>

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
                        <h1 class="h3 mb-0 text-gray-800">Liste des produits</h1>

                        <div class="form-actions">
                            <a href="../../dashboard.php" class="btn btn-primary"> 
                            &#65513; Retour
                            </a>
                        </div>

                    </div>

                        <form method="GET" class="row g-3 mb-4">

                            <div class="col-md-5">
                                <input type="text" name="search" class="form-control" placeholder="Nom du produit à chercher">
                            </div>

                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary ">Rechercher</button>
                            </div>
                        </form>

                                <?php 

                                    $message = isset($_GET['message']) ? $_GET['message'] : '';

                                    if($message == "productUpdated"){
                                      echo  '<div class="alert alert-success alert-dismissible text-center" role="alert">';
                                        echo '<button type="button" class="close" data-dismiss="alert" aria-label="Close">';
                                         echo '<span aria-hidden="true">&times;</span>
                                            </button>';
                                            echo "Produit modifié avec succès";
                                        echo '</div>';
                                    }

                                    elseif($message == "productDeleted"){
                                        echo  '<div class="alert alert-success alert-dismissible text-center" role="alert">';
                                          echo '<button type="button" class="close" data-dismiss="alert" aria-label="Close">';
                                           echo '<span aria-hidden="true">&times;</span>
                                              </button>';
                                              echo "Produit supprimé avec succès";
                                          echo '</div>';
                                      }

                                      elseif($message == "productAdded"){
                                        echo  '<div class="alert alert-success alert-dismissible text-center" role="alert">';
                                          echo '<button type="button" class="close" data-dismiss="alert" aria-label="Close">';
                                           echo '<span aria-hidden="true">&times;</span>
                                              </button>';
                                              echo "Produit ajouté avec succès";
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
                                                <th class="text-center">#</th>
                                                <th class="text-center">Nom</th>
                                                <th class="text-center">Prix</th>
                                                <th class="text-center">Catégorie</th>
                                                <th class="text-center">Quantité</th>
                                                
                                                <?php if (isAdmin()): ?>
                                                     <th class="text-center" colspan="3">Action</th>
                                                <?php endif; ?>
                                               

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($res)): ?>
                                                <?php foreach($res as $produits): ?>  
                                                    <tr>
                                                            <td class="text-center"><?= strtoupper($produits->id); ?></td>
                                                            <td class="text-center"><?= $produits->nom; ?></td>
                                                            <td class="text-center">
                                                                <span class="badge badge-success"> 
                                                                    <?= $produits->prix; ?> FCFA
                                                                </span>
                                                            </td>
                                                            
                                                            <td class="text-center"><?= $produits->libelle; ?></td>
                                                            <td class="text-center">
                                                                <?php if( $produits->quantite == 0 ) : ?>
                                                                    <span class="badge badge-danger"> Stock épuisé </span>
                                                                <?php else : ?>
                                                                    <?= $produits->quantite ?>
                                                                <?php endif ; ?>
                                                            </td>
                                                            <!-- <td class="text-center">
                                                                <a href="viewProduit.php?Produit=<?= $produits->id ?>">
                                                                    <button type="button" class="btn btn-success mb-1">Voir</button>
                                                                </a>
                                                            </td> -->
                                                            <?php if(isAdmin()) : ?>
                                                                <td class="text-center">
                                                                    <a href="editerProduit.php?Produit=<?= $produits->id ?>">
                                                                        <button type="button" class="btn btn-primary mb-1" >Modifier</button>
                                                                    </a>
                                                                </td>
                                                                <td class="text-center">
                                                                    <a href="supprimerProduit.php?Produit=<?= $produits->id ?>">
                                                                        <button type="button" class="btn btn-danger mb-1 delete-btn">Supprimer</button>
                                                                    </a>
                                                                </td>
                                                            <?php endif ; ?>    

                                                    </tr>
                                                <?php endforeach; ?> 
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="6" class="text-center">Aucun produit trouvé.</td>
                                                </tr>
                                            <?php endif; ?>      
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

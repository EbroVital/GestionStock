<?php 
    session_start();
    
    if(!isset($_SESSION['nom'])){
        header("Location: dashboard.php");
    }
    
    require "../../config/connexion.php";

    // recuperer tous les utilisateurs par ordre decroissante
    $sql = $connexion->prepare("SELECT * FROM utilisateurs ORDER BY id DESC");
    $sql->execute();
    $users = $sql->fetchAll(PDO::FETCH_OBJ);
    
    // Vérification que la requête est bien de type POST et que l'id est défini
    // if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bloquer'])) {
        
    //     // Préparation de la requête SQL pour bloquer l'utilisateur
    //     // Ici, on met à jour la colonne 'bloque' à 1 (bloqué)
    //     $stmt = $connexion->prepare("UPDATE utilisateurs SET bloque = 1 WHERE id = :id");
    //     $stmt->bindValue(':id', $_POST['bloquer'], PDO::PARAM_INT);

    //     // Exécution de la requête
    //     if ($stmt->execute()) {
    //         // Redirection vers la page de la liste après le blocage
    //         header("Location: listUser.php?message=userBlocked");
            
    //     } else {
    //         header("Location: listUser.php?message=userError");
    //     }
    // } 

    // action de blocage ou deblocage de l'utilisateur

    // if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {
    //     $id = intval($_POST["id"]);

    //     // Récupérer le statut actuel
    //     $query = $connexion->prepare("SELECT bloque FROM utilisateurs WHERE id = ?");
    //     $query->execute([$id]);
    //     $user = $query->fetch();

    //     if ($user) {
    //         // Inverser le statut (1 -> 0 ou 0 -> 1)
    //         $new_status = $user["bloque"] ? 0 : 1;
    //         $update = $connexion->prepare("UPDATE utilisateurs SET bloque = ? WHERE id = ?");
    //         $update->execute([$new_status, $id]);

    //         if($new_status == 1){
    //             header("Location: listUser.php?message=userBlocked");
    //         } 
    //         else if($new_status == 0){
    //             header("Location: listUser.php?message=userDeblock");
    //         }
                
               
    //     }
    // }

?>




<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Liste des utilisateurs</title>

    <!-- Custom fonts for this template-->
    <link href="../../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="../../css/sb-admin-2.min.css" rel="stylesheet">
<!-- 
    <style>
         .actif { background-color: #d4edda; color: #155724; }
         .bloque { background-color: #f8d7da; color: #721c24; }
         /* .debloquer { background-color: green; color: white; }
        .bloquer { background-color: red; color: white; } */
    </style>

    <script>
        function confirmation(event, message) {
            if (!confirm(message)) {
                event.preventDefault();
            }
        }
    </script> -->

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
                        <h1 class="h3 mb-0 text-gray-800">Liste des utilisateurs</h1>
                        
                        <div class="form-actions">
                            <a href="../../dashboard.php" class="btn btn-primary"> 
                            &#65513; Retour
                            </a>
                        </div>

                    </div>


                                <?php 

                                    $message = isset($_GET['message']) ? $_GET['message'] : '';

                                    if($message == "userBlocked"){
                                        echo  '<div class="alert alert-success alert-dismissible text-center" role="alert">';
                                          echo '<button type="button" class="close" data-dismiss="alert" aria-label="Close">';
                                           echo '<span aria-hidden="true">&times;</span>
                                              </button>';
                                              echo "Utilisateur bloqué avec succès";
                                          echo '</div>'; 
                                    } else if($message == "userDeblock"){
                                        echo  '<div class="alert alert-info alert-dismissible text-center" role="alert">';
                                          echo '<button type="button" class="close" data-dismiss="alert" aria-label="Close">';
                                           echo '<span aria-hidden="true">&times;</span>
                                              </button>';
                                              echo "Utilisateur débloqué avec succès";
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
                                                <th class="text-center">Email</th>
                                                <th class="text-center">Fonction</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach($users as $user): ?>  
                                            <tr>
                                                <td> <?= $user->id; ?> </td>

                                                <td class="text-center">
                                                    <?= strtoupper($user->nom); ?>
                                                </td>
                                                
                                                <td class="text-center"><?= $user->email; ?></td>

                                                <td class="text-center"><?= $user->role; ?></td>
                                                   
                                                <?php if($user->role == "admin") : ?>
                                                    <td class="text-center">
                                                        <a href="supprimerUser.php?User=<?= $user->id ?>">
                                                            <button type="button" class="btn btn-danger mb-1 delete-btn disabled">Supprimer</button>
                                                        </a>
                                                    </td>
                                                <?php else : ?>
                                                        <td class="text-center">
                                                        <a href="supprimerUser.php?User=<?= $user->id ?>">
                                                            <button type="button" class="btn btn-danger mb-1 delete-btn ">Supprimer</button>
                                                        </a>
                                                    </td>
                                                <?php endif ; ?>    
                                                
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="card-footer"></div>
                            </div>    
                        </div>
                    </div>

                    <!-- Content Row -->

                    

                    <!-- Content Row -->
                    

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


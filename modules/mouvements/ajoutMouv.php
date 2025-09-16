<?php 

    session_start();

    require "../../config/connexion.php";
    require "../../config/fonctions.php";

    // Vérifier que l’utilisateur est connecté
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../../login.php");
        exit;
    } else {
        $user_id = $_SESSION['user_id'];
        $user_role = $_SESSION['role'];
    }

    // recuperer tous les produits
    $sql = $connexion->prepare("SELECT * FROM produits ORDER BY id DESC");
    $sql->execute();
    $res = $sql->fetchAll(PDO::FETCH_OBJ);

    // if (isset($_POST['valider'])){
        
    //     if(empty($_POST['produit_id']) && empty($_POST['type']) && empty($_POST['quantite'])){
    //         $msg = "Tous les champs sont requis !";
    //     }  
    //     else {
    //         $produit_id =  verifyInput($_POST['produit_id']);
    //         $type = verifyInput($_POST['type']) ;
    //         $quantite = verifyInput($_POST['quantite']);

    //         // Vérifier l'existence du produit
    //         $stmtStock = $connexion->prepare("SELECT quantite FROM produits WHERE id = :id");
    //         $stmtStock->execute([':id' => $produit_id]);
    //         $produit = $stmtStock->fetch(PDO::FETCH_ASSOC);

    //         if (!$produit) {
    //             $msg = "❌ Produit introuvable.";
    //         } 
    //             $stock_actuel = (int) $produit['quantite'];
                
    //         // Vérification des stocks pour les sorties
    //         if (strtoupper($type) === "SORTIE" && $quantite > $stock_actuel) {
    //             $msg = "❌ Stock insuffisant ! (Stock actuel : $stock_actuel, demandé : $quantite)";
    //         } else {

    //             $sql = $connexion->prepare("INSERT INTO mouvements (produit_id, user_id, type, quantite) VALUES (:produit_id, :user_id, :type, :quantite)");
            
    //             $sql->bindvalue(":produit_id", $produit_id, PDO::PARAM_INT);
    //             $sql->bindvalue(":user_id", $user_id, PDO::PARAM_INT);
    //             $sql->bindvalue(":type", $type);
    //             $sql->bindvalue(":quantite", $quantite);

    //             $sql->execute();

    //         }
    //         if($sql) {

    //             // Mise à jour du stock du produit
    //             if ($type === "ENTREE") {
    //                 $sql_update = "UPDATE produits SET quantite = quantite + :quantite WHERE id = :id";
    //             } else {
    //                 $sql_update = "UPDATE produits SET quantite = quantite - :quantite WHERE id = :id";
    //             }

    //             $stmt_update = $connexion->prepare($sql_update);
    //             $stmt_update->execute([
    //                 ':quantite' => $quantite,
    //                 ':id' => $produit_id
    //             ]);

    //             header("Location: listMouv.php");
    //             exit;

    //         } else {
    //             $msg = "Erreur pendant l'ajout de ce mouvement ";
    //         }


    //     }

    // }

    if (isset($_POST['valider'])) {

        // Validation des champs (attention aux OR)
        if (empty($_POST['produit_id']) || empty($_POST['type']) || empty($_POST['quantite'])) {
            $msg = "⚠️ Tous les champs sont requis !";
        } else {
            $produit_id = (int) verifyInput($_POST['produit_id']);
            $type = strtoupper(verifyInput($_POST['type'])); 
            $quantite = (int) verifyInput($_POST['quantite']);

            if ($quantite <= 0) {
                $msg = "⚠️ Quantité invalide.";
            }  
            else {
                try {
                    // Démarrer transaction
                    $connexion->beginTransaction();

                    // Option : vérif. existence du produit (peu coûteux)
                    $stmtCheck = $connexion->prepare("SELECT quantite FROM produits WHERE id = :id FOR UPDATE");

                    $stmtCheck->bindValue(":id", $produit_id);
                    $stmtCheck->execute();
                    $row = $stmtCheck->fetch(PDO::FETCH_ASSOC);

                    if (!$row) {
                        // produit introuvable
                        $connexion->rollBack();
                        $msg = "❌ Produit introuvable.";
                    }   
                    else {
                        $stock_actuel = (int)$row['quantite'];

                        if ($type === "SORTIE") {
                            // Méthode atomique : tenter de décrémenter seulement si stock suffisant
                            $stmtUpd = $connexion->prepare("UPDATE produits SET quantite = quantite - :quantite WHERE id = :id AND quantite >= :quantite");

                            $stmtUpd->bindValue(":quantite", $quantite);
                            $stmtUpd->bindValue(":id", $produit_id);
                            $stmtUpd->execute();

                            if ($stmtUpd->rowCount() === 0) {
                                // pas assez de stock
                                $connexion->rollBack();
                                $msg = "❌ Stock insuffisant ! (Stock actuel : $stock_actuel, demandé : $quantite)";
                            } else {
                                // Insert mouvement
                                $ins = $connexion->prepare("INSERT INTO mouvements (produit_id, user_id, type, quantite)
                                VALUES (:produit_id, :user_id, :type, :quantite)");

                                $ins->bindValue(":produit_id", $produit_id);
                                $ins->bindValue(":user_id", $user_id);
                                $ins->bindValue(":type", $type);
                                $ins->bindValue(":quantite", $quantite);
                                $ins->execute();

                                $connexion->commit();
                                header("Location: listMouv.php");
                                exit;
                            }

                        } 
                        else { // ENTREE
                            // On peut incrémenter le stock
                            $stmtUpd = $connexion->prepare("UPDATE produits SET quantite = quantite + :quantite WHERE id = :id");

                            $stmtUpd->bindValue(":quantite", $quantite);
                            $stmtUpd->bindValue(":id", $produit_id);

                            $stmtUpd->execute();

                            if ($stmtUpd->rowCount() === 0) {
                                $connexion->rollBack();
                                $msg = "❌ Impossible de mettre à jour le stock (produit introuvable).";
                            } else {
                                // Insert mouvement
                                $ins = $connexion->prepare("INSERT INTO mouvements (produit_id, user_id, type, quantite) VALUES (:produit_id, :user_id, :type, :quantite)");
                                
                                $ins->bindValue(":produit_id", $produit_id);
                                $ins->bindValue(":user_id", $user_id);
                                $ins->bindValue(":type", $type);
                                $ins->bindValue(":quantite", $quantite);

                                $ins->execute();

                                $connexion->commit();
                                header("Location: listMouv.php");
                                exit;
                            }
                        }
                    }
                }   catch (Exception $e) {
                    // en cas d'erreur -> rollback
                    if ($connexion->inTransaction()) {
                        $connexion->rollBack();
                    }
                    $msg = "Erreur serveur : " . $e->getMessage();
                }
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

        <title>Ajouter un mouvement</title>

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
                            <h1 class="h3 mb-0 text-gray-800">Nouvelle opération</h1>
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

                            <form action="ajoutMouv.php" method="post">

                               <label for="">Produit :</label>

                                <div class="form-group">
                                    <select name="produit_id" id="" class="form-control">
                                        <option value="">-- Sélectionner un produit --</option>
                                        <?php foreach ($res as $produit) : ?>
                                            <option value="<?= $produit->id ?>"><?= $produit->nom ?> (Stock: <?= $produit->quantite ?>)</option>
                                        <?php endforeach; ?>    
                                    </select>
                                </div>

                                <label>Type :</label>

                                <div class="form-group">
                                    <select name="type" class="form-control">
                                        <option value="">-- Sélectionnez le type --</option>
                                        <?php if ($user_role == "admin"): ?>
                                            <option value="ENTREE">Entrée</option>
                                        <?php endif; ?>
                                        <option value="SORTIE">Sortie</option>
                                    </select>
                                </div>

                                <label>Quantité :</label>

                                <div class="form-group">
                                    <input type="number" name="quantite" min="1" class="form-control">
                                </div>
                                
                                <div class="form-group"></div>

                                <div class="form-group">
                                    <input type="submit" class="btn btn-primary  btn-block" name="valider" value="Enregistrer">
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
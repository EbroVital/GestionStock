<?php 
    session_start();
    require("../../config/connexion.php");
    require("../../include/check_role.php");
    require("../../fpdf186/fpdf.php");


    if (isset($_GET['valider'])) {

        $date_debut  = $_GET['date_debut'] ?? '';
        $date_fin    = $_GET['date_fin'] ?? '';

        // Si les deux dates sont fournies et mal ordonnées, on inverse pour être tolérant
        // if (!empty($date_debut) && !empty($date_fin) && $date_debut > $date_fin) {
        //     $tmp = $date_debut;
        //     $date_debut = $date_fin;
        //     $date_fin = $tmp;
        // }

        // --- Construction de la requête dynamique ---
        $sql = "SELECT m.id, p.nom AS produit, m.type, m.quantite, m.date_mouvement, u.nom AS utilisateurs
                FROM mouvements m
                JOIN produits p ON m.produit_id = p.id
                JOIN utilisateurs u ON m.user_id = u.id
                WHERE 1=1";

        $params = [];

        // intervalle de dates
        if (!empty($date_debut) && !empty($date_fin)) {
            $sql .= " AND DATE(m.date_mouvement) BETWEEN :date_debut AND :date_fin";
            $params[':date_debut'] = $date_debut;
            $params[':date_fin'] = $date_fin;
        } elseif (!empty($date_debut)) {
            $sql .= " AND DATE(m.date_mouvement) >= :date_debut";
            $params[':date_debut'] = $date_debut;
        } elseif (!empty($date_fin)) {
            $sql .= " AND DATE(m.date_mouvement) <= :date_fin";
            $params[':date_fin'] = $date_fin;
        }

        $sql .= " ORDER BY m.date_mouvement DESC";

        $stmt = $connexion->prepare($sql);
        $stmt->execute($params);

    } else {

        // si pas de recherche, on affiche tout
        $stmt = $connexion->prepare("SELECT m.id, p.nom AS produit, m.type, m.quantite, m.date_mouvement,u.role, u.nom AS utilisateurs
        FROM mouvements m
        JOIN produits p ON m.produit_id = p.id
        JOIN utilisateurs u ON m.user_id = u.id
        ORDER BY m.date_mouvement DESC");
        $stmt->execute();

    }
    
    $mouvements = $stmt->fetchAll(PDO::FETCH_ASSOC);


    // exportation en PDF 

    if (isset($_GET['export'])) {

        $date_debut = $_GET['date_debut'];
        $date_fin   = $_GET['date_fin'];
        $export     = $_GET['export'];

        // Récupérer les mouvements
        $sql = "SELECT m.*, p.nom AS produit, u.nom AS utilisateur FROM mouvements m JOIN produits p ON m.produit_id = p.id
        JOIN utilisateurs u ON m.user_id = u.id
        WHERE 1=1";

        if (!empty($_GET['date_debut']) && !empty($_GET['date_fin'])) {
            $sql .= " AND m.date BETWEEN :date_debut AND :date_fin";
        }

        $stmt = $connexion->prepare($sql);

        if (!empty($_GET['date_debut']) && !empty($_GET['date_fin'])) {
            $stmt->bindParam(':date_debut', $_GET['date_debut']);
            $stmt->bindParam(':date_fin', $_GET['date_fin']);
        }

        $stmt->execute();

        $mouvements = $stmt->fetchAll(PDO::FETCH_ASSOC);
       

        if (!empty($mouvements)) {
            $date_fin_effective = $mouvements[0]['date_mouvement'];
            $date_debut_effective   = $mouvements[count($mouvements)-1]['date_mouvement'];

            // Reformatage lisible
            $date_debut_effective = date("d/m/Y", strtotime($date_debut_effective));
            $date_fin_effective   = date("d/m/Y", strtotime($date_fin_effective));
        } else {
            $date_debut_effective = $date_fin_effective = "-";
        }


        if ($export === "pdf") {

            // $date_mouvement = date("d/m/Y H:i", strtotime($mouvements['date_mouvement']));

            $pdf = new FPDF();
            $pdf->AddPage();
            $pdf->SetFont('Arial','B',14);
            $pdf->Cell(0,10,"Rapport des mouvements ($date_debut_effective au $date_fin_effective)",0,1,'C');
            $pdf->Ln(5);

            // En-têtes du tableau
            $pdf->SetFont('Arial','B',10);
            $pdf->Cell(40,10,"Produit",1);
            $pdf->Cell(25,10,"Type",1);
            $pdf->Cell(25,10,"Quantite",1);
            $pdf->Cell(45,10,"Date",1);
            $pdf->Cell(55,10,"Utilisateur",1);
            $pdf->Ln();


            // Contenu du tableau
            $pdf->SetFont('Arial','',10);
            foreach ($mouvements as $m) {
                $pdf->Cell(40,10,mb_convert_encoding($m['produit'], 'ISO-8859-1', 'UTF-8'),1);
                $pdf->Cell(25,10,$m['type'],1);
                $pdf->Cell(25,10,$m['quantite'],1);
                $pdf->Cell(45,10,mb_convert_encoding($m['date_mouvement'], 'ISO-8859-1', 'UTF-8'),1);
                $pdf->Cell(55,10,mb_convert_encoding($m['utilisateur'], 'ISO-8859-1', 'UTF-8'),1);
                $pdf->Ln();
            }

            $pdf->Output("I", "rapport_mouvements.pdf"); // I = inline (affiché dans le navigateur)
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

        <title>Liste des mouvements</title>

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
                            <h1 class="h3 mb-0 text-gray-800">Liste des opérations</h1>

                            <div class="form-actions">
                                <a href="../../dashboard.php" class="btn btn-primary"> 
                                &#65513; Retour
                                </a>
                            </div>

                        </div>

                        <?php if(isAdmin()) : ?>
                            <form method="GET" action="listMouv.php" class="row mb-4 d-sm-flex align-items-center">

                                <div class="col-md-3">
                                    <label for="date_debut" class="form-label">Date début :</label>
                                    <input type="date" id="date_debut" name="date_debut" class="form-control">
                                </div>

                                <div class="col-md-3">
                                    <label for="date_fin">Date fin :</label>
                                    <input type="date" id="date_fin" name="date_fin" class="form-control">
                                </div>

                                <div class="col-md-3 mt-4">
                                    <button type="submit" name="valider" class="btn btn-primary" value="search">Rechercher</button>
                                </div>

                                <?php if(isset($_GET['valider'])) : ?>
                                    <div class="col-md-3 mt-4">
                                        <button type="submit" class="btn btn-primary" name="export" value="pdf">Exporter en PDF</button>
                                    </div>
                                <?php endif ; ?>    
                            </form>
                        
                        <?php endif; ?>        

                        <!-- Content Row -->
                        <div class="row">
                            <div class="col-lg-12 mb-4">
                                <div class="card">
                                    <div class="table-responsive">
                                        <table class="table align-items-center table-flush">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th class="text-center">Produit</th>
                                                    <th class="text-center">Type</th>
                                                    <th class="text-center">Quantité</th>
                                                    <th class="text-center">Date & Heure</th>
                                                    <th class="text-center">Effectué par</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                
                                                <?php if (!empty($mouvements)): ?>
                                                    <?php foreach ($mouvements as $mouv): ?>
                                                        <?php if(isAdmin()) : ?>
                                                            <tr>
                                                            <td class="text-center"><?= htmlspecialchars($mouv['produit']) ?></td>
                                                            <td class="text-center">
                                                                <?php if ($mouv['type'] === 'entree'): ?>
                                                                        <span class="badge bg-success text-white">Entrée</span>
                                                                    <?php else: ?>
                                                                        <span class="badge bg-danger text-white">Sortie</span>
                                                                    <?php endif; ?>
                                                            </td>
                                                            <td class="text-center">
                                                                <?= htmlspecialchars($mouv['quantite'])  ;?> 
                                                            </td>
                                                            <td class="text-center"><?= htmlspecialchars($mouv['date_mouvement']) ?></td>
                                                            
                                                                <td class="text-center"><?= htmlspecialchars($mouv['utilisateurs']) ?></td>
                                                               
                                                            </tr>
                                                        <?php else : ?>
                                                           <?php if($mouv['role'] == "employe") :?> 
                                                            <tr>
                                                            <td class="text-center"><?= htmlspecialchars($mouv['produit']) ?></td>
                                                            <td class="text-center">
                                                                <?php if ($mouv['type'] === 'entree'): ?>
                                                                        <span class="badge bg-success text-white">Entrée</span>
                                                                    <?php else: ?>
                                                                        <span class="badge bg-danger text-white">Sortie</span>
                                                                    <?php endif; ?>
                                                            </td>
                                                            <td class="text-center">
                                                                <?= htmlspecialchars($mouv['quantite'])  ;?> 
                                                            </td>
                                                            <td class="text-center"><?= htmlspecialchars($mouv['date_mouvement']) ?></td>
                                                            
                                                                <td class="text-center"><?= htmlspecialchars($mouv['utilisateurs']) ?></td>
                                                              
                                                            </tr>
                                                           <?php endif; ?> 
                                                        <?php endif ;?>    
                                                        
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="6" class="text-center">Aucune opération trouvée.</td>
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

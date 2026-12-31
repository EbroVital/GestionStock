<?php 
    session_start();

    require "config/connexion.php";
    require "include/check_role.php";
    require "config/fonctions.php";


    if(!isset($_SESSION['user_id'])){
        header("Location:index.php");
    }

    $verif = false;

    // Nombre de produits
    $stmt = $connexion->query("SELECT COUNT(*) as total_produits FROM produits");
    $total_produits = $stmt->fetch(PDO::FETCH_OBJ)->total_produits;

    // Nombre de catégories
    $stmt = $connexion->query("SELECT COUNT(*) as total_categories FROM categories");
    $total_categories = $stmt->fetch(PDO::FETCH_OBJ)->total_categories;

    // Nombre de mouvements
    $stmt = $connexion->query("SELECT COUNT(*) as total_mouvements FROM mouvements");
    $total_mouvements = $stmt->fetch(PDO::FETCH_OBJ)->total_mouvements;

    // Stock total
    $stmt = $connexion->query("SELECT SUM(quantite) as stock_total FROM produits");
    $stock_total = $stmt->fetch(PDO::FETCH_OBJ)->stock_total;

    // Liste des produits
    $stmt = $connexion->query("SELECT id, nom, quantite FROM produits ORDER BY nom ASC");
    $prods = $stmt->fetchAll(PDO::FETCH_OBJ);

    // Gains totaux sur les ventes
    $stmt = $connexion->query("SELECT SUM(prix * m.quantite) AS gains
        FROM mouvements m
        JOIN produits p ON m.produit_id = p.id
        WHERE m.type = 'sortie' ");
    $gains = $stmt->fetch(PDO::FETCH_OBJ)->gains;

    // gains pour chaque produits
    $sql = "SELECT p.nom, 
               SUM(m.quantite) AS total_sortie,
               p.prix,
               (p.prix * SUM(m.quantite)) AS gain_total
        FROM mouvements m
        JOIN produits p ON m.produit_id = p.id
        WHERE m.type = 'sortie'
        GROUP BY p.id, p.nom, p.prix
        ORDER BY gain_total DESC";

    $stmt = $connexion->query($sql);
    $gainProduit = $stmt->fetchAll();

    // liste des produits vendus (sortie)
    $stmt = $connexion->prepare("SELECT COUNT(*) as sortie FROM mouvements JOIN produits WHERE mouvements.produit_id = produits.id AND type = 'sortie' ");
    $stmt->execute();
    $produits = $stmt->fetch();

    // les employés enregistrés
    $stmt = $connexion->prepare("SELECT COUNT(*) as nbr FROM utilisateurs WHERE role = 'employe'"); 
    $stmt->execute();
    $nbr = $stmt->fetch(PDO::FETCH_OBJ)->nbr;
    // var_dump($nbr);


    // toutes les années si aucun choix n'est fait par l'utilisateur
    $years = $connexion->query("SELECT * FROM stock.annee")->fetchAll(PDO::FETCH_OBJ);
    

    // si l'utilisateur a choisi une année spécifique
    if(isset($_GET['year']) && !empty($_GET['year'])){

        $selectedYear = strip_tags($_GET['year']);

        $stmt = $connexion->prepare("SELECT * FROM stock.annee WHERE idYear = :year");
        $stmt->bindParam(':year', $selectedYear, PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_OBJ);

        if($data){

            $verif = true;

            // les catégories disponibles pour l'année sélectionnée
            $stmt = $connexion->prepare("SELECT COUNT(*) as total_categories FROM categories WHERE annee_id = :year");
            $stmt->bindParam(':year', $selectedYear, PDO::PARAM_INT);
            $stmt->execute();
            $total_cat = $stmt->fetch(PDO::FETCH_OBJ)->total_cat;

            // les gains sur les produits vendus pour l'année sélectionnée
            $stmt = $connexion->prepare("SELECT SUM(prix * m.quantite) AS gains
                FROM mouvements m
                JOIN produits p ON m.produit_id = p.id
                WHERE m.type = 'sortie' AND YEAR(m.date_mouvement) = :year");
            $stmt->bindParam(':year', $selectedYear, PDO::PARAM_INT);
            $stmt->execute();
            $gainsProd = $stmt->fetch(PDO::FETCH_OBJ);

            // gains pour chaque produits en fonction de l'année sélectionnée
            $sql = "SELECT p.nom, 
               SUM(m.quantite) AS total_sortie,
               p.prix,
               (p.prix * SUM(m.quantite)) AS gain_total
                FROM mouvements m
                JOIN produits p ON m.produit_id = p.id
                WHERE m.type = 'sortie' AND YEAR(m.date_mouvement) = :year
                GROUP BY p.id, p.nom, p.prix
                ORDER BY gain_total DESC";

            $stmt = $connexion->prepare($sql);
            $stmt->bindParam(':year', $selectedYear, PDO::PARAM_INT);
            $stmt->execute();
            $gainYear = $stmt->fetchAll();


            // les produits vendus pour l'année sélectionnée
            $stmt = $connexion->prepare("SELECT COUNT(*) as sortie FROM mouvements JOIN produits WHERE mouvements.produit_id = produits.id AND type = 'sortie' AND YEAR(mouvements.date_mouvement) = :year");
            $stmt->bindParam(':year', $selectedYear, PDO::PARAM_INT);
            $stmt->execute();
            $sortie = $stmt->fetch(PDO::FETCH_OBJ)->sortie;

            // les mouvements pour l'année sélectionnée
            $stmt = $connexion->prepare("SELECT COUNT(*) as total_mouvements FROM mouvements WHERE YEAR(date_mouvement) = :year");
            $stmt->bindParam(':year', $selectedYear, PDO::PARAM_INT);       
            $stmt->execute();
            $mouvements = $stmt->fetch(PDO::FETCH_OBJ)->mouvements;

            // le stock total pour l'année sélectionnée
            $stmt = $connexion->prepare("SELECT SUM(quantite) as stock_total FROM produits WHERE YEAR(date_ajout) = :year");
            $stmt->bindParam(':year', $selectedYear, PDO::PARAM_INT);
            $stmt->execute();
            $stocks = $stmt->fetch(PDO::FETCH_OBJ)->stocks;

            // les employés enregistrés pour l'année sélectionnée
            $stmt = $connexion->prepare("SELECT COUNT(*) as total_employes FROM utilisateurs WHERE role = 'employe' AND YEAR(date_inscription) = :year");
            $stmt->bindParam(':year', $selectedYear, PDO::PARAM_INT);   
            $stmt->execute();
            $total_employes = $stmt->fetch(PDO::FETCH_OBJ)->total_employes;

        } else {
            // L'année sélectionnée n'est pas valide, vous pouvez gérer cette situation ici
            header("Location: dashboard.php");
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

    <title>Tableau de bord</title>

    <!-- Custom fonts for this template-->
     

    <link href="/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

        <!-- Custom styles for this template-->
    <link href="/css/sb-admin-2.min.css" rel="stylesheet">

    
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
           <?php include "include/sidebar.php"; ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                  <?php  include "include/header.php"; ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Tableau de bord</h1>
                        <?php if (isAdmin()):?>
                          
                          <form action="" method="GET">  
                            <select name="year" id="" class="form-control w-100" onchange="this.form.submit()"> 
                                <option>-- Choisir l'année de travail --</option>
                                <?php foreach($years as $year) : ?>
                                    <option value="<?= $year->idYear ?> <?= (isset($_GET['year']) && $_GET['year'] == $year->idYear) ? 'selected' : ''; ?>">
                                        <?= htmlspecialchars($year->libelle); ?> 
                                    </option>
                                <?php endforeach; ?>    
                            </select>
                          </form>  

                        <?php endif; ?>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                    <!-- view for admin -->

                        <?php if(isAdmin()): ?>
                            <!-- Les categories disponibles -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-left-primary shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                    Catégories disponibles  </div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800"> 
                                                    
                                                    <?= $verif == true ? $total_cat : $total_categories; ?>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Gains sur les produits -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-left-danger shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                                    Gains sur les produits vendus
                                                </div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800"> 
                                                    <?= $verif == true ? number_format($gainsProd ?? 0) : number_format($gains ?? 0) ?> FCFA
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    
                            <!-- Produits vendus -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-left-success shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                  Produits vendus
                                                </div>
                                                <div class="h6 mb-0 font-weight-bold text-gray-800"> 
                                                
                                                    <?= $verif == true ? $sortie : $produits['sortie']; ?>
                                                   
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    
                            <!-- Stock total -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-left-secondary shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Stocks Totals</div>
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col-auto">
                                                        <div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
                                                            <?= $verif == true ? $stocks : $stock_total ?? 0 ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Employés enregistrés -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-left-info shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                    Employés enregistrés</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">

                                                    <?= $verif == true ? $total_employes : $nbr ?? 0;  ?>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- les mouvements -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-left-warning shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                    Mouvements
                                                </div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?= $verif == true ? $mouvements : $total_mouvements ?? 0 ?>
                                                </div>
                                            </div>
                                        
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- gains sur les produits vendus -->
                            <div class="card mb-4 col-xl-3 mb-4">
                                <div class="card-header bg-dark text-white">
                                     Gains sur les produits vendus
                                </div>
                                <div class="card-body">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Produit</th>
                                                <th class="text-center">Quantité vendue</th>
                                                <th class="text-center">Prix Unitaire</th>
                                                <th class="text-center">Gain Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if($verif == false && !empty($gainProduit)) :?>
                                                <?php foreach($gainProduit as $g): ?>
                                                    <tr>
                                                        <td class="text-center"><?= htmlspecialchars($g['nom']) ?></td>
                                                        <td class="text-center"><?= $g['total_sortie'] ?></td>
                                                        <td class="text-center"><?= number_format($g['prix'], 0, ',', ' ') ?> F CFA</td>
                                                        <td class="text-center"><strong><?= number_format($g['gain_total'], 0, ',', ' ') ?> F CFA</strong></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php elseif($verif == true && !empty($gainYear)) : ?>
                                                <?php foreach($gainYear as $gain): ?>
                                                    <tr>
                                                        <td class="text-center"><?= htmlspecialchars($gain['nom']) ?></td>
                                                        <td class="text-center"><?= $gain['total_sortie'] ?></td>
                                                        <td class="text-center"><?= number_format($gain['prix'], 0, ',', ' ') ?> F CFA</td>
                                                        <td class="text-center"><strong><?= number_format($gain['gain_total'], 0, ',', ' ') ?> F CFA</strong></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else : ?>
                                                <tr>
                                                    <td class="text-center" colspan="4"> Aucun produit vendu pour l'instant... </td>
                                                </tr>
                                            <?php endif; ?>    
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                         <!-- view for employees -->

                        <?php else: ?>

                            <!-- l'administrateur -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-left-warning shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                    Administrateurs</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">

                                                    <?php 
                                                        

                                                        $sql = $connexion->prepare("SELECT nom FROM utilisateurs WHERE role = 'admin' ");
                                                        $sql->execute();
                                                        $result = $sql->fetch(PDO::FETCH_OBJ);

                                                        echo $result->nom;
                                                        

                                                    ?>
                                                    
                                                </div>
                                            </div>
                                        
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- les produits disponibles -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-left-success shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                  Produits disponibles
                                                </div>
                                                <div class="h6 mb-0 font-weight-bold text-gray-800"> 
                                                    <?= $total_produits ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- le stock total -->
                            <div class="col-xl-3 md-6 mb-4">
                                <div class="card border-left-primary shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                    Stocks Totals
                                                </div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800"> 
                                                    <?= $stock_total ?>
                                                </div>
                                            </div>
                                            <!-- <div class="col-auto">
                                                <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- les produits en stock -->
                            <div class="card mb-4 col-xl-3 mb-4">
                                <div class="card-header bg-dark text-white">
                                     Produits en stock
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="text-center">ID</th>
                                                <th class="text-center">Nom du produit</th>
                                                <th class="text-center">Quantité</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if($prods) : ?>
                                                <?php foreach ($prods as $p) : ?>
                                                    <tr>
                                                        <td class="text-center"><?= $p->id; ?></td>
                                                        <td class="text-center"><?= htmlspecialchars($p->nom); ?></td>
                                                        <td class="text-center"><?= $p->quantite; ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else : ?>
                                                <tr>
                                                    <td class="text-center" colspan="3">
                                                        Aucun produit en stock pour le moment...
                                                    </td>
                                                </tr>
                                            <?php endif; ?>    
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        
                        <?php endif; ?>     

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
                    <a class="btn btn-primary" href="deconnexion.php">Quitter</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="../vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="../js/demo/chart-area-demo.js"></script>
    <script src="../js/demo/chart-pie-demo.js"></script>

</body>

</html>
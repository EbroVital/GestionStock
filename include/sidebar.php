
<?php 
    require_once("check_role.php"); 
    require_once __DIR__ . "/../config/config.php";
?>

<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= BASE_URL ?>/dashboard.php">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Entreprise</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="<?= BASE_URL ?>/dashboard.php">
                    <span>Tableau de bord</span>
                </a>
            </li>

            <?php if (isAdmin()): ?>
                <div class="sidebar-heading">
                    <!-- Catégories -->
                </div>
                <!-- Nav Item - Utilities Collapse Menu -->
                <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
                        aria-expanded="true" aria-controls="collapseUtilities">
                        <!-- <i class="fas fa-fw fa-folder"></i> -->
                        <span>Catégories</span>
                    </a>
                    <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
                        data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <a class="collapse-item" href="<?= BASE_URL ?>/modules/categories/ajoutCat.php">Ajouter une catégorie</a>
                            <a class="collapse-item" href="<?= BASE_URL ?>/modules/categories/listCat.php">La liste des catégorie</a>
                        </div>
                    </div>
                </li>
                <!-- Divider -->
                <hr class="sidebar-divider">
                <!-- Heading -->
                <div class="sidebar-heading">
                    <!-- Produits -->
                </div>
                <!-- Nav Item - Pages Collapse Menu -->
                <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages"
                        aria-expanded="true" aria-controls="collapsePages">
                        <!-- <i class="fas fa-fw fa-folder"></i> -->
                        <span>Produits</span>
                    </a>
                    <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <!-- <h6 class="collapse-header">Login Screens:</h6> -->
                            <a class="collapse-item" href="<?= BASE_URL ?>/modules/produits/ajoutProduit.php">Ajouter un produit</a>
                            <a class="collapse-item" href="<?= BASE_URL ?>/modules/produits/listProduit.php">La liste des produits</a>
                            
                        </div>
                    </div>
                </li>
                    <div class="sidebar-heading"></div>

                <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#col"
                        aria-expanded="true" aria-controls="col">
                        <!-- <i class="fas fa-fw fa-folder"></i> -->
                        <span>Opérations</span>
                    </a>
                    <div id="col" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <!-- <h6 class="collapse-header">Login Screens:</h6> -->
                            <a class="collapse-item" href="<?= BASE_URL ?>/modules/mouvements/ajoutMouv.php">Nouvelle opération</a>
                            <a class="collapse-item" href="<?= BASE_URL ?>/modules/mouvements/listMouv.php">Liste des opérations</a>
                            
                        </div>
                    </div>
                </li>
                    
                <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                        aria-expanded="true" aria-controls="collapseTwo">
                        <!-- <i class="fas fa-fw fa-cog"></i> -->
                        <span>Employés</span>
                    </a>
                    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <!-- <h6 class="collapse-header">Custom Components:</h6> -->
                            <a class="collapse-item" href="<?= BASE_URL ?>/modules/utilisateurs/listUser.php">La liste des employés</a>
                            <!-- <a class="collapse-item" href="cards.html">Cards</a> -->
                        </div>
                    </div>
                </li> 
            <?php else: ?>

                <hr class="sidebar-divider">
                <!-- Heading -->
                <div class="sidebar-heading">
                    
                </div>
                <!-- Nav Item - Pages Collapse Menu -->
                <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages"
                        aria-expanded="true" aria-controls="collapsePages">
                        <!-- <i class="fas fa-fw fa-folder"></i> -->
                        <span>Produits</span>
                    </a>
                    <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <!-- <h6 class="collapse-header">Login Screens:</h6> -->
                            <a class="collapse-item" href="<?= BASE_URL ?>/modules/produits/listProduit.php">La liste des produits</a>
                        </div>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#coll"
                        aria-expanded="true" aria-controls="coll">
                        <!-- <i class="fas fa-fw fa-folder"></i> -->
                        <span>Opérations</span>
                    </a>
                    <div id="coll" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <!-- <h6 class="collapse-header">Login Screens:</h6> -->
                            <a class="collapse-item" href="<?= BASE_URL ?>/modules/mouvements/ajoutMouv.php">Nouvelle opération</a>
                            <a class="collapse-item" href="<?= BASE_URL ?>/modules/mouvements/listMouv.php">Historique de mes <br>opérations</a>
                            
                        </div>
                    </div>
                </li>

            <?php endif; ?>    
 

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

</ul>
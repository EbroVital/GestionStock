<?php 
    session_start();
    require("config/fonctions.php");
    

    if (isset($_POST['valider'])) {

        if (empty($_POST['email']) && empty($_POST['password'])) {

            $msg = "Tous les champs sont réquis !";

        }   else {

                $email = verifyInput($_POST['email']) ;
                $password = verifyInput($_POST['password']) ; 

                require "config/connexion.php";

                $requete = $connexion->prepare('SELECT * FROM stock.utilisateurs WHERE email = :email');
                $requete->execute(array('email'=>$email));
                $result = $requete->fetch();

                if (!$result){
                    $msg = "Cette adresse Email n'est pas reconnu !";
                } else{

                    // Stocker l'utilisateur en session
                    $_SESSION['user_id'] = $result['id'];
                    $_SESSION['nom'] = $result['nom'];
                    $_SESSION['role'] = $result['role'];
                    $_SESSION['email'] = $email;

                    $passwordok = password_verify($password, $result['mdp']);

                    if ($passwordok) {
    
                        $_SESSION['user_id'] = $result['id'];
                        $_SESSION['nom'] = $result['nom'];
                        $_SESSION['role'] = $result['role'];
                        

                        header('Location:dashboard.php');
                        exit;
                        
                    } else {
                        $msg = 'Entrer un mot de passe valide ! ';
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

    <title>Se Connecter</title>

    <!-- Custom fonts for this template-->
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4"> 
                                            Bienvenue !
                                         </h1>
                                    </div>
                                    <?php 
                                        if(isset($msg)){
                                            echo '<div class="alert alert-info text-center" role="alert">';
                                            echo $msg;
                                            echo '</div>';
                                        }
                                    ?>
                                    <form class="user" method="post">
                                        <div class="form-group">
                                            <input type="email" class="form-control form-control-user"
                                                id="exampleInputEmail" aria-describedby="emailHelp"
                                                placeholder="Votre Addresse Email..." name="email">
                                        </div>

                                        <div class="form-group">
                                            <input type="password" class="form-control form-control-user"
                                                id="exampleInputPassword" placeholder="Votre mot de passe" name="password">
                                        </div>
                                        
                                        
                                        <input type="submit" class="btn btn-primary btn-user btn-block" name="valider" value="Se Connecter">
                                        
                                    </form>
                                    <hr>
                                    <div class="text-center">
                                        <a class="small" href="resetmdp.php">Mot de passe oublié ?</a>
                                    </div>
                                    <div class="text-center">
                                        <a class="small" href="inscription.php">Créer un compte !</a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 d-none d-lg-block bg-login-image">
                                <img src="../img/access.svg" alt="" style="width: 300px; margin:25px 30px;">
                            </div>

                        </div>
                    </div>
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

</body>

</html>
<?php
    session_start();
    require("config/fonctions.php");

    if (isset($_POST['valider'])) {

        if(empty($_POST['email']) || filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)){

            $msg = "Veuillez entrez une adresse email valide !!";
    
        } 
        if (empty($_POST['password']) || $_POST['password'] != $_POST['password2']) {

            $msg = "Veuillez entrez un mot de passe valide !!";

        } else {

            $email = verifyInput($_POST['email']);
            $password = verifyInput($_POST['password']);

            $newpassword = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
            require 'config/connexion.php';
    
            $requete = $connexion->prepare('UPDATE stock.utilisateurs SET mdp =:mdp WHERE email =:email');
    
            $requete->bindValue(':email', $email);
            $requete->bindValue(':mdp', $newpassword);
    
            $requete->execute();
    
            $sql = $connexion->prepare('SELECT * FROM stock.utilisateurs WHERE email = :email');
            $sql->execute(array('email'=>$email));
            $result = $sql->fetch();
            
            if($requete){

                if($result){

                    $_SESSION['nom'] = $result['nom'];
                    header('location:dashboard.php');

                }

            }  else {
                $msg = "Erreur survenue lors de la modification, Réessayez !";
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

    <title>Mot de passe oublié</title>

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
                                        <h1 class="h4 text-gray-900 mb-2">Vous avez oublié votre mot de passe ?</h1>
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
                                            id="exampleInputPassword" placeholder="Votre nouveau mot de passe" name="password">
                                        </div>
                                        <div class="form-group">
                                            <input type="password" class="form-control form-control-user"
                                            id="exampleInputPassword" placeholder="Confirmer le mot de passe" name="password2">
                                        </div>
                                        <input type="submit" class="btn btn-primary btn-user btn-block" value="Modifier le mot de passse" name="valider">
                                           
                                    </form>
                                    <hr>
                                    <div class="text-center">
                                        <a class="small" href="inscription.php">Créer un compte !</a>
                                    </div>
                                    <div class="text-center">
                                        <a class="small" href="index.php">Déjà un compte ? Se Connecter !</a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 d-none d-lg-block bg-password-image">
                                <img src="../img/password.svg" alt="" style="width: 300px; margin:100px 30px;">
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
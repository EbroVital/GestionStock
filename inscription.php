<?php

    // session_start();

     require("config/fonctions.php");

     if($_SERVER['REQUEST_METHOD'] == "POST"){

        $nom =verifyInput($_POST['nom']) ;
        $email = verifyInput($_POST['email']) ;
        $password = verifyInput($_POST['password']) ;
        $role = verifyInput($_POST['role']);
        
        if(empty($_POST['nom']) AND empty($_POST['email'] AND empty($_POST['password'] AND empty($_POST['role'])))){
            $msg = "Tous les champs sont réquis !";
        }
        else if(empty($_POST['email']) OR !filter_var($email, FILTER_VALIDATE_EMAIL)){
            $msg = "Entrez une adresse Email valide !";
        }
        else if(empty($_POST['password']) OR $_POST['password'] != $_POST['password2']){
            $msg = "Les mots de passe ne correspondent pas !";
        }
        else {
            require 'config/connexion.php';
    
            $req = $connexion->prepare('SELECT * FROM utilisateurs WHERE email = :email');
            $req->bindvalue(':email', $email);
            $req->execute();
            $resultat = $req->fetch();
        
            if($resultat){
                $msg ='un compte existe déjà avec l\'adresse e-mail que vous avez choisi !';
            }
    
            else {

                $password = password_hash($password, PASSWORD_DEFAULT);
    
                $sql = $connexion->prepare("INSERT INTO utilisateurs (nom,email,mdp,role) VALUES (:nom,  :email, :mdp, :role)");

                $sql->bindValue(':nom', $nom);
                $sql->bindValue(':email', $email);
                $sql->bindValue(':mdp', $password);
                $sql->bindValue(':role', $role);
        
                $sql->execute();
    
                if ($sql) {
                    
                    $msg = 'Inscription éffectué, Cliquez <a href="index.php">&#65515; ici &#65513;</a> pour vous Connectez !!';
                      
                }else{
                    $msg = 'Erreur survenue lors de l\'enregistrement, Veuillez réessayer !';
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

    <title>Inscription</title>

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

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    
                    <div class="col-lg-7">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Créer un compte !</h1>
                            </div>

                                <?php 
                                    if(isset($msg)){
                                        echo '<div class="alert alert-info text-center" role="alert">';
                                        echo $msg;
                                        echo '</div>';
                                    }
                                ?>

                            <form method="post" class="user">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control" id="exampleFirstName"
                                    placeholder="Votre nom" name="nom">
                                </div>  
                                
                                <div class="form-group">
                                    <select name="role" class="form-control">
                                        <option value="">-- Choisissez votre fonction --</option>
                                        <option value="employe">employe</option>
                                        <option value="admin">admin</option>
                                    </select>
                                </div>
                              

                                <div class="form-group">
                                    <input type="email" class="form-control form-control" id="exampleInputEmail"
                                        placeholder="Une adresse Email" name="email" >
                                </div>
                                <div class="form-group">
                                    <input type="password" class="form-control form-control"
                                    id="exampleInputPassword" placeholder="Un mot de passe" name="password" >
                                </div>    

                                <div class="form-group">
                                    <input type="password" class="form-control form-control"
                                    id="exampleRepeatPassword" placeholder="Confirmez le mot de passe" name="password2" >
                                </div>
                                        
                                <input type="submit" class="btn btn-primary btn btn-block" name="valider" value="Enregistrer">
                                    
                            </form>
                            <hr>
                            <div class="text-center">
                                <a class="small" href="resetmdp.php">Mot de passe oublié ?</a>
                            </div>
                            <div class="text-center">
                                <a class="small" href="index.php">Déjà un compte ? Se Connecter !</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5 d-none d-lg-block bg-register-image">
                        <img src="../img/signUp.svg" alt="" style="width: 300px; margin:200px 20px ;">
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
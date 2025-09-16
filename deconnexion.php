<?php

  session_start();

  if(isset($_SESSION['nom']) && $_SESSION['user_id']){

    session_destroy();
    session_unset();
    header("Location:index.php");
  } 
  else if (isset($_SESSION['nom'])) {

    session_destroy();
    session_unset();
    header("Location:dashboard.php");
    
  }

  
?>
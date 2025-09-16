<?php 
 

 try{

    $connexion = new PDO("mysql:host=localhost;dbname=stock", "root", "");
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
 } catch(Exception $e){
    $e->getMessage();
 }

    

?>
<?php

require_once dirname(__DIR__)."/core/database.php";

function getAnneScolaire(){
     $connexion = connexionDB();
$sql = "SELECT * FROM anneeScolaire
        WHERE actif = 1";

 $resultnquery($connexion,$sql,false);
 $connexion = null;
 return $result; 
} 

      
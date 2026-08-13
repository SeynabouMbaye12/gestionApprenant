<?php

 require_once dirname(__DIR__)."/Models/anneeScolaireModels.php";

function Affichernotes(){

   $matieres = getAlltable('matiere');
   $periodes = getAlltable('periode');
   $classe = getAlltable('classe');
    
  getAllTable($tablename);

    require_once dirname(__DIR__)."/Views/accueil.html.php";
}


function login (){


        require_once dirname(__DIR__)."/Views/connexion.html.php";


}

<?php

function recupererclasse():array{
    $db = connexionDB();
    $sql = "SELECT * FROM classes";

 $result =  query($db,$sql,false);
 $db=null;

   return $result;

}


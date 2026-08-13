<?php

function recupererperiode():array{
    $db = connexionDB();
    $sql = "SELECT * FROM periode";

 $result =  query($db,$sql,false);
 $db=null;
   return $result;

}

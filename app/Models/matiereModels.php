<?php
function listermatiere():array{
    $db = connexionDB();
    $sql = "SELECT * FROM matieres";

 $result =  query($db,$sql,false);
 $db=null;
   return $result;

}

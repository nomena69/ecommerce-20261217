<?php

class categorie{


    public function liste_categorie(){
        $db = Flight::db();
        $requete = $db->prepare("SELECT * FROM categorie");
        $requete->execute();
        return $requete->fetchAll();
    }

}



?>
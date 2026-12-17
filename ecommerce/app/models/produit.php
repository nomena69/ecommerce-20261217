<?php

class produit
{
    public static function tous_les_produits()
    {
        $db = Flight::db();
        $sql = "SELECT p.id, p.nom, p.prix, p.description, p.photo, p.categorie_id, c.nom AS categorie_nom
                FROM produits p
                LEFT JOIN categorie c ON p.categorie_id = c.id
                ORDER BY p.id ASC";
        $stmt = $db->query($sql);
        return $stmt->fetchAll();
    }

    public static function produits_par_categorie($idCategorie)
    {
        $db = Flight::db();
        $sql = "SELECT p.id, p.nom, p.prix, p.description, p.photo, p.categorie_id, c.nom AS categorie_nom
                FROM produits p
                LEFT JOIN categorie c ON p.categorie_id = c.id
                WHERE p.categorie_id = :categorie_id
                ORDER BY p.id ASC";
        $stmt = $db->prepare($sql);
        $stmt->execute([':categorie_id' => $idCategorie]);
        return $stmt->fetchAll();
    }

    public static function derniers_produits($idCategorie, $limite)
    {
        $db = Flight::db();
        $sql = "SELECT p.id, p.nom, p.prix, p.description, p.photo, p.categorie_id, c.nom AS categorie_nom
                FROM produits p
                LEFT JOIN categorie c ON p.categorie_id = c.id
                WHERE p.categorie_id = :categorie_id
                ORDER BY p.id DESC
                LIMIT :limite";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':categorie_id' => (int) $idCategorie,
            ':limite'       => (int) $limite
        ]);
        return $stmt->fetchAll();
    }

    public static function fiche_produit($id){
        $db = Flight::db();
        $sql = "SELECT p.id, p.nom, p.prix, p.description, p.photo, p.categorie_id, c.nom AS categorie_nom
                FROM produits p
                LEFT JOIN categorie c ON p.categorie_id = c.id
                WHERE p.id = :id";
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => (int) $id]);
        $produit = $stmt->fetch();

        return $produit ?: null;
    }

    public static function produits_similaires($id, $categorieId, $limite){
        $db = Flight::db();
        $sql = "SELECT p.id, p.nom, p.prix, p.description, p.photo, p.categorie_id, c.nom AS categorie_nom
                FROM produits p
                LEFT JOIN categorie c ON p.categorie_id = c.id
                WHERE p.id != :id
                ORDER BY 
                    CASE 
                        WHEN p.categorie_id = :categorie_id 
                            THEN 0 
                            ELSE 1 
                            END, 
                p.id DESC
                LIMIT :limite";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':id'           => (int) $id,
            ':categorie_id' => (int) $categorieId,
            ':limite'       => (int) $limite
        ]);
        return $stmt->fetchAll();
    }
}
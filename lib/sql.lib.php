<?php
// Constante qui dépendent de chaque projet et qui doivent être secrète
// DONC : il faut les placer en dehors du chemin du site Web
// Il faut apprendre comment faire ça par vous-même
const HOTE = "db";
const UTIL = "teetim";
const MDP = "teetim";
const BD = "teetim";

// Librairie de code pour manipuler les données relationnelles

/**
 * Établit une connexion au serveur de BD.
 * @return PDO Objet de connexion PDO
 * 
 */
function connexion() {
    $dsn = "mysql:host=".HOTE.";dbname=".BD.";charset=utf8mb4";
    return new PDO($dsn, UTIL, MDP, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_SILENT,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
    ]);
}

// // Étape 1 : se connecter phpmyadmin et faire une requête sql en [tableau]
// /**
//  * Soumet une *requête paramétrée* au serveur BD.
//  * @param PDO $cnx Objet de connexion.
//  * @param string $req Chaine contenant une commade SQL.
//  * @param array $param Tableau contenant les valuers de remplacement dans la requête SQL.
//  *                     Par défaut ce tableau est vide.
//  * @return PDOStatement|false le résultat de la requête ou false si la requête échoue. 
//  */
// function requete($cnx, $req, $param=[]) {
//     //  stmt == set ¦ cnx == connexion
//     $stmt = $cnx->prepare($req);
//     if($stmt === false){
//         return false;
//     }
//     return $stmt->execute($param) ? $stmt : false;
// }

// function creer() {

// }
// /**
//  * Soumet une *requête paramétrée* de lecture de données (SELECT) au serveur BD.
//  * @param PDO $cnx Objet de connexion.
//  * @param string $req Chaine contenant une commade SQL.
//  * @param array $param Tableau contenant les valuers de remplacement dans la requête SQL.
//  *                     Par défaut ce tableau est vide.
//  *@return array Un tableau contenant le jeu d'enregirstrements correspondant à la reqête 
//  *                  de lecture de données SELECT. Si la requête échoue, un table vide 
//  */
// function lire($cnx, $req, $param=[]) {
//     $res = requete($cnx, $req, $param);
//     if($res===false){
//         return[];
//     }
//     return $res->fetchAll();
// }

// function modifier() {

// }

// function supprimer() {

// }
?>

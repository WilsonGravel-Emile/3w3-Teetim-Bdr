<?php

/** Librairie de code du Catalogue de produits TeeTIM */

/**
 * Obtient le tableau des thèmes
 * @param PDO $cnx Objet de connexion PDO
 * @return object[] Tableau des thèmes (chaque thème est un objet PHP ayant les props id)
 */
function obtenirThemes($cnx){
  $cnx = connexion();
  return lire($cnx, "SELECT * FROM theme");
}

/**
 * 
 */
function obtenirProduits($cnx){
  return [];
}
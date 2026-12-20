<?php
require('database.php');

function get_utensils() {
    global $db;
    $query = 'SELECT DISTINCT * FROM utensils';
    $statement = $db->prepare($query);
    $statement->execute();
    $utensils = $statement->fetchAll();
    $statement->closeCursor();
    return $utensils;
}

function add_utensil($utensil_name, $utensil_description, $utensil_type, $utensil_year_purchased) {
    global $db;
    $query = 'INSERT INTO utensils (utensil_name, utensil_description, utensil_type, utensil_year_purchased)
              VALUES (:utensil_name, :utensil_description, :utensil_type, :utensil_year_purchased)';
    $statement = $db->prepare($query);
    $statement->bindValue(':utensil_name', $utensil_name);
    $statement->bindValue(':utensil_description', $utensil_description);
    $statement->bindValue(':utensil_type', $utensil_type);
    $statement->bindValue(':utensil_year_purchased', $utensil_year_purchased);
    $result = $statement->execute();
    $statement->closeCursor();
    return $statement->rowCount();
}

function get_utensil_types() {
    global $db;
    $query = 'SELECT DISTINCT utensil_type FROM utensils';
    $statement = $db->prepare($query);
    $statement->execute();
    $utensil_types = $statement->fetchAll();
    $statement->closeCursor();
    return $utensil_types;
}
?>
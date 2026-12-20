<?php 
require('database.php');

function get_users(){
    global $db; //gets the database connection from database.php. use global to access the variable in the function
    $query = 'SELECT user_id, first_name, last_name, email FROM users'; // the query
    $statement = $db->prepare($query); // prepares the query for execution and returns a statement object
    $statement->execute(); // executes the statement
    $users = $statement->fetchAll(); //gets all rows and returns them as an array
    $statement->closeCursor();
    return $users; 
}

function login($email, $password){
    global $db;
    $query = 'SELECT user_id, first_name, last_name, email
              FROM users
              WHERE email = :email AND password = md5(:password)';
    $statement = $db->prepare($query);
    $statement->bindParam(':email', $email);
    $statement->bindParam(':password', $password);
    $statement->execute();
    $user = $statement->fetch(PDO::FETCH_BOTH);
    $statement->closeCursor();
    return $user;
}

?>
<?php

//start the session
session_start();

//generate a random number between 1 and 10
$random_num = rand(1,10);

//grabs the text submitted by the user using filter_input
$user_guess = filter_input(INPUT_GET, 'guess', FILTER_SANITIZE_STRING);

if($random_num > 6){
    $direction = "left";
}else{
    $direction = "right";
}

//set a session variable
$_SESSION['user_guess'] = $user_guess;

//actual varible of direction
$_SESSION['actual_direction'] = $direction;

//redirect back to index.php
header("Location: index.php");

?>
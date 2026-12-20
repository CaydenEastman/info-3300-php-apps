<?php

//start the session
session_start();

//variables
$user_guess_display = "";
$actual_direction_display = "";
$result = "";

//check to see if there is an enrty in the seesion for user guess and actual direction
if(!isset($_SESSION['user_guess'])){
    $user_guess = "";
}else{
    $user_guess = $_SESSION['user_guess'];
    $user_guess_display = "<br>Your guess was " . $_SESSION['user_guess'] . "<br>";
}

if(!isset($_SESSION['actual_direction'])){
    $actual_direction = "";
}else{
    $actual_direction = $_SESSION['actual_direction'];
    $actual_direction_display = "The actual direction was " . $_SESSION['actual_direction'] . "<br>";
}

//check to see if the user guess and actual direction are the same
if($user_guess == $actual_direction){
    $result = "<div id='result'>Way to go, you guessed it!</div>";
  
}elseif($user_guess != $actual_direction){
    $result = "<div id='result'>Good try, do you want to try again?</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>RoboMovers</title>
</head>
<body>
    <h1>Guess the robot's movement (left or right)</h1>
        <div id="page_content">
            <form action="move.php" method="GET">
                <input type="text" name="guess" placeholder="Enter left or right" required>
                <button type="submit">Guess</button>
                <?php
                    echo $user_guess_display;
                    echo $actual_direction_display;
                    echo $result;
                ?>

            </form>
        </div>
</body>
</html>
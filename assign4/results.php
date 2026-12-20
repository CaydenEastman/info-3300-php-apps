<?php
    session_start();
    if (!isset($_SESSION['username']) || !isset($_SESSION['logged_in']) ){
        header('Location: index.php?errors=You must login to play the game');
    }
    if(!isset($_SESSION['memero_answer_one']) || !isset($_SESSION['memero_answer_two']) ){
        header('Location: index.php?errors=You must answer the questions to see your results');
    }
    $user_answer_one = filter_input(INPUT_POST, 'user_answer_one', FILTER_VALIDATE_INT);
    $user_answer_two = filter_input(INPUT_POST, 'user_answer_two', FILTER_VALIDATE_INT);
    $memero_answer_one = $_SESSION['memero_answer_one'];
    $memero_answer_two = $_SESSION['memero_answer_two'];

    if($user_answer_one == $memero_answer_one && $user_answer_two == $memero_answer_two){
        $outcome_message = "Congratulations! You are a genius!";
    }else {
        $outcome_message = "Sorry, you did not answer correctly. Maybe use smaller numbers next time?";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Results</title>

</head>
<body>
    <?php include('header.php'); ?>
    <div id="data_entry">
        <h1><?=$outcome_message?></h1>

    </div>
</body>
</html>
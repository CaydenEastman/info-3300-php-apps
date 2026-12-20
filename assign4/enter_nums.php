<?php
    session_start();
    if( !isset($_SESSION['username']) || !isset($_SESSION['logged_in'])) {
        header('Location: index.php?errors=You must login to play the game');
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Enter 5 numbers</title>
</head>
<body>
    <?php include('header.php'); ?>
    <div id="data_entry">
        <form action="questions.php" method="post">
            Number 1: <input type="text" name="one" placeholder="Enter number 1"><br>
            Number 2: <input type="text" name="two" placeholder="Enter number 2"><br>
            Number 3: <input type="text" name="three" placeholder="Enter number 3"><br>
            Number 4: <input type="text" name="four" placeholder="Enter number 4"><br>
            Number 5: <input type="text" name="five" placeholder="Enter number 5"><br>
            <button id="submit_numbers">Submit</button>
        </form>

    </div>
</body>
</html>
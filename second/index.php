<?php
$welcome = "Welomce to Mistery House";
$monster = "Snake";
$greeting = "Hello, I am a $monster";

var_dump($greeting);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <h1><?php print $welcome;?></h1>
    <?php echo "The $monster is here"; ?>
    <br><br>
    <?php print "What are you going to do?";?>
</body>
</html>
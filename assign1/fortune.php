<?php

#Initializes three arrays to store different types of fortunes: relationships, money, and fame.
$relationships_array[] = "You will have to choose between two friends.";
$relationships_array[] = "You will meet someone special.";
$relationships_array[] = "You will make a new friend.";

$money_array[] = "You will receive unexpected money.";
$money_array[] = "You will have financial success in your career.";
$money_array[] = "You will find a valuable item worth millions.";

$fame_array[] = "You will be famous in the future.";
$fame_array[] = "You will be recognized for your talents.";
$fame_array[] = "You will be admired by many.";

# This section generates random indices for each of the arrays to select a random fortune for 
# relationships, money, and fame.
$relationships_random = random_int(0, count($relationships_array) - 1); 
$money_random = random_int(0, count($money_array) - 1);
$fame_random = random_int(0, count($fame_array) - 1);

#select a random nuber between 0 and 100
$lucky_number = random_int(0, 100);

# This section retrieves the fortunes from the arrays using the random indices generated in the previous step.
$relationships_fortune = $relationships_array[$relationships_random];
$money_fortune = $money_array[$money_random];
$fame_fortune = $fame_array[$fame_random];

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Dial a Fortune</title>
    </head>
    <body> by Cayden Eastman
        <h1><?php echo $relationships_fortune; ?></h1>
        <h1><?php echo $money_fortune; ?></h1>
        <h1><?php echo $fame_fortune; ?></h1>
        <!--Lucky number loops with a for loop to print all the numbers from 0 to the lucky number-->
        <h1>Lucky Number</h1>
        <?php 
            for($i=0; $i<= $lucky_number; $i++){
                echo $i . " ";
            }
        ?>
    </body>
</html>
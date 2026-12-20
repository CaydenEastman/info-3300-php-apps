<?php

    #capturing user input
    $first_name = filter_input(INPUT_GET, "first_name");
    $last_name = filter_input(INPUT_GET, "last_name");
    $minor_name = filter_input(INPUT_GET, "minor_name");
    $minor_age = filter_input(INPUT_GET, "minor_age");
    $minor_birth_date = filter_input(INPUT_GET, "minor_birth_date");
    $street = filter_input(INPUT_GET, "street");
    $city= filter_input(INPUT_GET, "city");
    $state = filter_input(INPUT_GET, "state");
    $zip = filter_input(INPUT_GET, "zip");
    $email = filter_input(INPUT_GET, "email");
    $signature = filter_input(INPUT_GET, "signature");
    $agree = filter_input(INPUT_GET, "agree");

    #capturing error messages, if any
    $first_name_error = filter_input(INPUT_GET, "first_name_error");
    $last_name_error = filter_input(INPUT_GET, "last_name_error");
    $minor_name_error = filter_input(INPUT_GET, "minor_name_error");
    $minor_age_error = filter_input(INPUT_GET, "minor_age_error");
    $minor_birth_date_error = filter_input(INPUT_GET, "minor_birth_date_error");
    $street_error = filter_input(INPUT_GET, "street_error");
    $city_error = filter_input(INPUT_GET, "city_error");
    $state_error = filter_input(INPUT_GET, "state_error");
    $zip_error = filter_input(INPUT_GET, "zip_error");
    $email_error = filter_input(INPUT_GET, "email_error");
    $signature_error = filter_input(INPUT_GET, "signature_error");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="styles.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carnival Waiver</title>
</head>
<body>
    <h1 id="head_waiver">CPE Carnival Waiver</h1> <img src="ferris_wheel.jpg" alt="ferris wheel" id="ferris_wheel">
    <div id="waiver">
        <form action="result.php" method="get">
            <p>Guardian first name <input type="text" name="first_name" placeholder="first name" value="<?= $first_name ?>"></p>
            <div class="errors"><?php echo $first_name_error ?></div>

            <p>Guardian last name <input type="text" name="last_name" placeholder="last name" value="<?= $last_name ?>"></p>
            <div class="errors"><?php echo $last_name_error ?></div>

            <p>Minor's name <input type="text" name="minor_name" placeholder="minor's name" value="<?= $minor_name ?>"></p>
            <div class="errors"><?php echo $minor_name_error ?></div>

            <p>Minor's age <input type="number" name="minor_age" placeholder="age" value="<?= $minor_age ?>"></p>
            <div class="errors"><?php echo $minor_age_error ?></div>

            <p>Minor's date of birth <input type="date" name="minor_birth_date" value="<?= $minor_birth_date ?>"></p>
            <div class="errors"><?php echo $minor_birth_date_error ?></div>

            <p>Street: <input type="text" name="street" placeholder="street" value="<?= $street ?>"></p>
            <div class="errors"><?php echo $street_error ?></div>

            <p>City: <input type="text" name="city" placeholder="city" value="<?= $city ?>"></p>
            <div class="errors"><?php echo $city_error ?></div>

            <p>State: <input type="text" name="state" placeholder="state" value="<?= $state ?>"></p>
            <div class="errors"><?php echo $state_error ?></div>

            <p>Zip code: <input type="text" name="zip" placeholder="zip" value="<?= $zip ?>"></p>
            <div class="errors"><?php echo $zip_error ?></div>

            <p>Guardian's email address: <input type="email" name="email" placeholder="email" value="<?= $email ?>"></p>
            <div class="errors"><?php echo $email_error ?></div>

            <p>Please type your name in the text area <br>
                <textarea name="signature" placeholder="type your name here"><?= $signature ?></textarea>
            </p>
            <div class="errors"><?php echo $signature_error ?></div>

            <p>I agree to allow my child to play Dial-a-Fortune games
                <input type="radio" name="agree" value="true"  <?= $agree === 'true'  ? 'checked' : '' ?>> Yes
                <input type="radio" name="agree" value="false" <?= $agree === 'false' ? 'checked' : '' ?>> No
            </p>

            <p><button type="submit">Submit</button></p>
        </form>
    </div>
</body>
</html>
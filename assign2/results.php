<?php
$professions = ["dentist"=>0, "doctor"=>0, "pharmacist"=>0 ];

#1. Where do you prefer to workout?
$workout_location = filter_input(INPUT_GET, "location", );
if( !is_null($workout_location))
    if($workout_location == "country_club")
        $professions["dentist"]++;
    else if($workout_location == "outside")
        $professions["doctor"]++;
    else if($workout_location == "other")
        $professions["pharmacist"]++;

#2. Check all the recreation activites you want to pursue in your life.
$activity_count = 0;

$activities = filter_input(INPUT_GET, "activity", FILTER_SANITIZE_SPECIAL_CHARS, FILTER_REQUIRE_ARRAY);
if(!is_null($activities)) {
    $activity_count = count($activities);

    if($activity_count >= 3){
        $professions["dentist"]++;
    } else if($activity_count == 2){
        $professions["doctor"]++;
    } else {
        $professions["pharmacist"]++;
    }
}

#3. Type your favorite boys name.
$boys_name = filter_input(INPUT_GET, "boys_name");
$boys_vowel_count = vowel_count($boys_name);
if($boys_vowel_count >= 4){
    $professions["pharmacist"]++;
} else if($boys_vowel_count >= 2){
    $professions["dentist"]++;
} else {
    $professions["pharmacist"]++;
}

#4. Type your favorite girls name.
$girls_name = filter_input(INPUT_GET, "girls_name");
$girls_vowel_count = vowel_count($girls_name);
if($girls_vowel_count >= 4){
    $professions["pharmacist"]++;
} else if($girls_vowel_count >= 2){
    $professions["dentist"]++;
} else {
    $professions["pharmacist"]++;
}

#5. Describe one of your talents.
$talents = filter_input(INPUT_GET, "talents");
$talent_length = strlen($talents);
if ($talent_length >= 40){
    $professions["pharmacist"]++;
} else if($talent_length >= 20){
    $professions["dentist"]++;
} else {
    $professions["doctor"]++;
}

#6. Which of the follwing are you most likely to do?
$most_likely = filter_input(INPUT_GET, "most_likely");
if($most_likely == "salon"){
    $professions["dentist"]++;
} else if($most_likely == "suplement"){
    $professions["pharmacist"]++;
} else if($most_likely == "stitch"){
    $professions["doctor"]++;
}

#7. Select all the TV shows you like.
$tv_shows = filter_input(INPUT_GET, "tv_shows", FILTER_SANITIZE_SPECIAL_CHARS, FILTER_REQUIRE_ARRAY);
$doctor_show_count = 0;
if(!is_null($tv_shows)){
    $tv_show_count = count($tv_shows);
    if($tv_show_count > 4){
        $professions["pharmacist"]++;
    } else {
        if(in_array("house", $tv_shows)){
            $doctor_show_count++;
        }
        if(in_array("greys_anatomy", $tv_shows)){
            $doctor_show_count++;
        }
        if(in_array("chicago_hope", $tv_shows)){
            $doctor_show_count++;
        }
        if($doctor_show_count > 1){
            $professions["doctor"]++;
        } else {
            $professions["dentist"]++;
        }
    } 
}

#functions
function vowel_count($name){
    $vowels = ["a", "e", "i", "o", "u", "A", "E", "I", "O", "U"];
    $vowel_count = 0;
    for($i = 0; $i < strlen($name); $i++){
        if(in_array($name[$i], $vowels)){
            $vowel_count++;
        }
    }
    return $vowel_count;
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Test Results</title>
</head>
<body>
    <h1>Cayden's Personalities and Professions</h1>
    <div id="results">
        <h3>Our propietary algorithm has uncovered the following</h3>
        <h3>
            Results:<br/>
            <p class="results_display">
            <?php
                foreach($professions as $key => $value){
                    echo $key . ' = ' . $value . '<br/>';
                }
            ?>
            </p>
        </h3>
        <h3>
            <?php
                #display the profession with the highest score, and if there is a tie, display both professions
                $max_score = max($professions);
                $best_professions = [];
                foreach($professions as $key => $value){
                    if($value == $max_score){
                        $best_professions[] = $key;
                    }
                }
                echo "You are best suited for the following profession(s): " . implode(', ', $best_professions);
            ?>
        </h3>

    </div>
</body>
</html>
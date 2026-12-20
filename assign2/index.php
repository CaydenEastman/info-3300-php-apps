<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel ="stylesheet" href="styles.css">
    <title>Personalities and Professions</title>

</head>
<body>
    <h1>Welcome to Cayden's Personalities and Professions</h1>
    <h3>Answer the following questions and our system will match you to a profession.</h3>
    <div id="questionnaire">
        <form method="get" action="results.php">
        <ol>
            <li>Where do you prefer to workout?</li>
                <input type="radio" name="location" value="country_club">The Country Club</input>
                <input type="radio" name="location" value="outside">Outside</input>
                <input type="radio" name="location" value="other">I would rather eat potato chips than workout</input><br><br/>

            <li>Check all the recreation activites you want to pursue in your life.</li>
                <input type="checkbox" name="activity[]" value="wake_surfing">Wake Surfing</input><br>
                <input type="checkbox" name="activity[]" value="snowmobiling">Snowmobiling</input><br>
                <input type="checkbox" name="activity[]" value="reading">Reading</input><br>
                <input type="checkbox" name="activity[]" value="extreme_hiking">Extreme Hiking</input><br>
                <input type="checkbox" name="activity[]" value="visiting_foreign_countries">Visiting Foreign Countries</input><br>
                <input type="checkbox" name="activity[]" value="motorcycle">Motorcycle Tours of the US</input><br><br/>

            <li>Type your favorite boys name.</li>
                <input type="text" name="boys_name" placeholder="enter name"><br><br/>

            <li>Type your favorite girls name.</li>
                <input type="text" name="girls_name" placeholder="enter name"><br><br/>

            <li>Describe one of your talents.</li>
                <textarea name="talents" cols="30" rows="10"></textarea><br><br/>

            <li>Which of the follwing are you most likely to do?</li>
                <select name="most_likely">
                    <option value="salon">Go to a tanning salon</option>
                    <option value="suplement">Take human growth hormones (HGH)</option>
                    <option value="stitch">Stitch up your own finger</option>
                </select><br><br/>

            <li>Select all the TV shows you like.</li>
                <select name="tv_shows[]" size="9" multiple>
                    <option value="house">House</option>
                    <option value="breaking_bad">Breaking Bad</option>
                    <option value="housewives_of_beverly_hills">Housewives of Beverly Hills</option>
                    <option value="greys_anatomy">Grey's Anatomy</option>
                    <option value="ncis">NCIS</option>
                    <option value="csi_newyork">CSI: New York</option>
                    <option value="chicago_hope">Chicago Hope</option>
                    <option value="the_bachelor">The Bachelor</option>
                    <option value="survivor">Survivor</option>
                </select><br><br/>


            <input type="submit" value="Submit">

        </ol>
        </form>
    </div>

</body>
</html>
<?php include '../view/header.php'; ?>
<main>
    <section>
        <h1>Add a Utensil</h1>
        <form action="/EXAM2/utensils/index.php?action=add_utensil" method="post">
            <input type="hidden" name="action" value="add_utensil_data">
            Utensil Name: <input type="text" name="utensil_name"><br>
            Utensil Description: <input type="text" name="utensil_description"><br>
            Utensil Type:
                <select name="utensil_type">
                    <?php foreach($utensil_types as $utensil_type) : ?>
                        <option value="<?=$utensil_type[0]?>"><?= $utensil_type[0]?></option>
                    <?php endforeach; ?><br>
                </select><br>
            Utensil Year Purchased: <input type="text" name="utensil_year_purchased"><br>
            <input type="submit" value="Add Utensil">
        </form>
    </section>
</main>
<?php include '../view/footer.php'; ?>
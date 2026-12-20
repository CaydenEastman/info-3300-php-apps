<?php include '../view/header.php'; ?>
<main>
  <section>
      <h1>Add An Answer</h1>
   <form action="/e2r/answers/index.php" method="post">
    <input type="hidden" name="action" value="create_answers_data"/>
    Answer Text: <input type="text" name="answer_text"/><br/>
    Answer Type: 
      <select name="answer_type">
        <?php foreach($answer_types as $answer_type) : ?>
          <option value="<?=$answer_type[0]?>"><?=$answer_type[0]?></option>
        <?php endforeach; ?>
      </select><br/>
      <input type="submit" value="Create">
   </form>
  </section>
</main>
<?php include '../view/footer.php'; ?>

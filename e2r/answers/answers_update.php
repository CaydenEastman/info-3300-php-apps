<?php include '../view/header.php'; ?>
<main>
  <section>
      <h1>Update An Answer</h1>
       <form action="/e2r/answers/index.php" method="post">
           <input type="hidden" name="action" value="update_answers_data"/>
           <input type="hidden" name="answer_id" value="<?=$answer['answer_id']?>"/>
           Answer Text: 
           <input type="text" name="answer_text" value="<?=$answer['answer_text']?>"/><br/>
           Answer Type: 
           <select name="answer_type">
           <?php foreach($answer_types as $answer_type) : ?>
            <option value="<?=$answer_type[0]?>"
            <?php if($answer_type[0] == $answer['answer_type']) : ?>
                selected ="true"
            <?php endif; ?>
            ><?=$answer_type[0]?></option>
            <?php endforeach; ?>
            </select><br/>
           <input type="submit" value="Update">
       </form>
  </section>
</main>
<?php include '../view/footer.php'; ?>

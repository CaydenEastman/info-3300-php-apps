<?php include '../view/header.php'; ?>
<main>
 <section>
 <h1>Delete An Answer</h1>
 <form method="post" action="/e2r/answers/index.php">
   <input type="hidden" name="action" value="delete_answers"/>
   <input type="hidden" name="answer_id" value="<?=$answer['answer_id']?>"/>
   <table style="border: 1px solid black">
    <tr>
     <td>Answer Text</td>
     <td>AnswerType</td>
    </tr>
    <tr>
     <td><?=$answer['answer_text']?></td>
     <td><?=$answer['answer_type']?></td>
    </tr>
   </table>
   Are you sure you want to delete this answer? <input type="submit" value="yes" />
   </form>
 </section>
</main>
<?php include '../view/footer.php'; ?>

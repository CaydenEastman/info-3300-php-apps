<?php include '../view/header.php'; ?>
<main>
<section>
    <h1>All Answers</h1>
    <?php echo $message .'<br/>'; ?>
    <a href="/e2r/answers/index.php?action=create_answers">Add Answer</a>
    <table style="border: 1px solid black">
    <tr>
     <td>Answer</td>
     <td>AnswerType</td>
     <td>Action</td>
    </tr>
    <?php foreach($answers as $answer) : ?>
        <tr>
            <td><?=$answer['answer_text']?></td>
            <td><?=$answer['answer_type']?></td>
            <td>
            <a href="/e2r/answers/index.php?action=update_answers&answer_id=<?=$answer['answer_id']?>">Edit</a> | 
            <a href="/e2r/answers/index.php?action=delete_answers_confirm&answer_id=<?=$answer['answer_id']?>">Delete</a></td>
        </tr>

    <?php endforeach; ?>
    </table>
    <?php //var_dump($answers); ?>
</section>
</main>
<?php include '../view/footer.php'; ?>

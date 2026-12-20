<?php
require('database.php');

function create_answer ($answer_type, $answer_text){
   global $db;
   $query = 'INSERT INTO answers(answer_type, answer_text)
   VALUES(:answertype, :answertext)';  
   $statement = $db->prepare($query);
   $statement->bindParam(':answertype', $answer_type);
    $statement->bindParam(':answertext', $answer_text);
    $statement->execute();
    return $statement->rowCount();
}

function read_answers (){
   global $db;
   $query = 'SELECT answer_id, answer_text, answer_type from answers'; 
   $statement = $db->prepare($query);
   $statement->execute();
   $answers = $statement->fetchAll();
   $statement->closeCursor();
   return $answers;
}

function read_answer ($answer_id){
   global $db;
   $query = 'SELECT answer_id, answer_type, answer_text FROM answers
   WHERE answer_id = :answerid'; 
   $statement = $db->prepare($query);
   $statement->bindParam(':answerid', $answer_id);
   $statement->execute();
   $answer = $statement->fetch();
    $statement->closeCursor();
    return $answer;
}

function update_answer($answer_id, $answer_type, $answer_text){
   global $db;
   $query = 'UPDATE answers SET answer_text = :answertext, answer_type = :answertype
   WHERE answer_id = :answerid';
   $statement = $db->prepare($query);
   $statement->bindParam(':answerid', $answer_id);
    $statement->bindParam(':answertype', $answer_type);
    $statement->bindParam(':answertext', $answer_text);
    $statement->execute();
    return $statement->rowCount();
   
}

function delete_answer($answer_id){
   global $db;
   $query = 'DELETE FROM answers WHERE answer_id = :answerid'; 
   $statement = $db->prepare($query);
   $statement->bindParam(':answerid', $answer_id);
    $statement->execute();
    return $statement->rowCount();
}

function get_answer_type(){
   global $db;
   $query = 'SELECT DISTINCT answer_type from answers';  
   $statement = $db->prepare($query);
   $statement->execute();
    $answer_types = $statement->fetchAll();
    $statement->closeCursor();
    return $answer_types;
}
?>

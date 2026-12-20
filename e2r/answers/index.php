<?php
session_start();
require('../model/answers_db.php');

$action = filter_input(INPUT_POST, 'action');
if ($action == NULL) {
 $action = filter_input(INPUT_GET, 'action');
 if ($action == NULL) {
     $action = 'read_answers';
 }
}

if($action == 'create_answers'){
 $answer_types = get_answer_type();
 include('answers_create.php');
}

else if($action == 'create_answers_data'){
 $answer_text = filter_input(INPUT_POST, 'answer_text');
 $answer_type = filter_input(INPUT_POST, 'answer_type');
 $record_added = create_answer($answer_type, $answer_text);
 $message='';
 if($record_added > 0){
     $message = "Answer Added";
 }
 else{
     $message = "Error Adding Answer";
 }
 $answers = read_answers();
 include('answers_read.php');
}

else if($action == 'read_answers'){
 $message='';
 $answers = read_answers();
 include('answers_read.php');

}

else if($action == 'update_answers'){
 $answer_id = filter_input(INPUT_GET, 'answer_id');
 $answer = read_answer($answer_id);
 $answer_types = get_answer_type();
 include('answers_update.php');


}

else if($action == 'update_answers_data'){
 $answer_id = filter_input(INPUT_POST, 'answer_id');
 $answer_text = filter_input(INPUT_POST, 'answer_text');
 $answer_type = filter_input(INPUT_POST, 'answer_type');
 $recoreds_added = update_answer($answer_id, $answer_type, $answer_text);
 $message='';
 if($recoreds_added > 0){
     $message = "Answer Updated";
 }
 else{
     $message = "Error Updating Answer";
 }
 $answers = read_answers();
 include('answers_read.php');
}

else if($action == 'delete_answers_confirm'){
 $answer_id = filter_input(INPUT_GET, 'answer_id');
 $answer = read_answer($answer_id);
 include('answers_delete.php');

}

else if($action == 'delete_answers'){
 $answer_id = filter_input(INPUT_POST, 'answer_id');
  $deleted_rows = delete_answer($answer_id);
  $message='';
  if($deleted_rows > 0){
      $message = "Answer Deleted";
  }
  else{
      $message = "Error Deleting Answer";
  }
    $answers = read_answers();
    include('answers_read.php');
}

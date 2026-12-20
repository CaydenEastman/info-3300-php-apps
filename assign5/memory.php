<?php
class Memory {
    //properties
    public $question1;
    public $question2;
    public $coutcome;

    //methods
    public function __construct($question1, $question2, $outcome){
        $this->question1 = $question1;
        $this->question2 = $question2;
        $this->outcome = $outcome;
    }

    #getters
    public function getQuestion1(): string{
        return $this->question1;
    }
    public function getQuestion2(): string{
        return $this->question2;
    }
    public function getOutcome(): string{
        return $this->outcome;
    }

    #toString method
    public function __toString(): string{
        return "Question 1: " . $this->getQuestion1() . "<br>" . 
        "Question 2: " . $this->getQuestion2() . "<br>" . 
        "Outcome: " . $this->getOutcome();    
    }
}



?>
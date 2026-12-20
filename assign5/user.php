<?php
class User {
    //properties
    public $username;
    public $waiver_filled;

    //methods
    public function __construct($username, $waiver_filled){
        $this->username = $username; 
        $this->waiver_filled = $waiver_filled;
    }

    #getters
    public function getUsername(): string{
        return $this->username;
    }
    public function getWaiverFilled(): bool{
        return $this->waiver_filled;
    }

    #toString method
    public function __toString(): string{
        return "Username: " . $this->getUsername() . " | " . "Waiver filled out: " . ($this->getWaiverFilled() ? 'Yes' : 'No'); 
    }

}



?>
<?php
class Fortune {
    //properties
    public $relationship;
    public $money;
    public $fame;
    public $lucky_number;

    //methods
    public function __construct($relationship, $money, $fame, $lucky_number){
        $this->relationship = $relationship;
        $this->money = $money;
        $this->fame = $fame;
        $this->lucky_number = $lucky_number;
    }

    #getters
    public function getRelationship(): string{
        return $this->relationship;
    }
    public function getMoney(): string{
        return $this->money;
    }
    public function getFame(): string{
        return $this->fame;
    }
    public function getLuckyNumber(): int{
        return $this->lucky_number;
    }

    #toString method
    public function __toString(): string{
        return "Relationships: " . $this->getRelationship() . "<br>" . 
        "Wealth: " . $this->getMoney() . "<br>" . 
        "Fame: " . $this->getFame() . "<br>" . 
        "Lucky Number: " . $this->getLuckyNumber();
    }
}



?>
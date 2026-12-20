<?php
class Career {
    //properties
    public $dentist_score;
    public $doctor_score;
    public $pharmacist_score;
    public $career;

    //methods
    #constructor
    public function __construct($dentist_score, $doctor_score, $pharmacist_score, $career){
        $this->dentist_score = $dentist_score;
        $this->doctor_score = $doctor_score;
        $this->pharmacist_score = $pharmacist_score;
        $this->career = $career;
    }

    #getters
    public function getDentistScore(): int{
        return $this->dentist_score;
    }
    public function getDoctorScore(): int{
        return $this->doctor_score;
    }
    public function getPharmacistScore(): int{
        return $this->pharmacist_score;
    }
    public function getCareer(): string{
        return $this->career;
    }

    #toString method
    public function __toString(): string{
        return $this->getDentistScore() . $this->getDoctorScore() .  $this->getPharmacistScore() . ' = ' . $this->getCareer();
    }
}
?>
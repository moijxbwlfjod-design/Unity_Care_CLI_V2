<?php
require_once "User.php";
class Patient extends User{
    protected $gender;
    protected $date;
    protected $address;

    function getGender(){
        return $this->gender;
    }

    function getDate(){
        return $this->date;
    }

    function getAddress(){
        return $this->address;
    }

    function setGender($gender){
        $this->gender = $gender;
    }

    function setDate($date){
        $this->date = $date;
    }

    function setAddress($addr){
        $this->gender;
    }
}

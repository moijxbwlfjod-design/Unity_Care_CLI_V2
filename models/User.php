<?php

class User{
    protected $firstName;
    protected $lastName;
    protected $role;
    protected $email;
    protected $phone;
    protected $created_at;
    protected $updated_at;

    function getfirstName(){
        return $this->firstName;
    }

    function getlastName(){
        return $this->lastName;
    }

    function getRole(){
        return $this->role;
    }

    function getEmail(){
        return $this->email;
    }

    function getPhone(){
        return $this->phone;
    }

    function getCreatedAt(){
        return $this->created_at;
    }

    function getUpdatedAt(){
        return $this->updated_at;
    }

    function setfirstName(string $fname){
        $this->firstName = $fname;
    }

    function setlastName(string $lname){
        $this->lastName = $lname;
    }

    function setRole(string $role){
        $this->role = $role;
    }

    function setPhone(string $phone){
        $this->phone = $phone;
    }

    function setEmail(string $email){
        $this->email = $email;
    }

    function setCreatedAt(string $created_at){
        $this->created_at = $created_at;
    }

    function setUpdatedAt(string $updated_at){
        $this->updated_at = $updated_at;
    }
}
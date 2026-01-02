<?php
require dirname(__DIR__) . '/Config/config.php';
class BaseModel {
    function showAll($tableName){
        if(!empty($tableName) && $tableName == "doctors" || $tableName == "patients" || $tableName == "departements" || $tableName == "medications" || $tableName == "appointments" || $tableName == "prescription"){
            $sql = "select * from $tableName";
            $stm = $conn->query($sql);
            $data = $stm->fetchAll(PDO::FETCH_ASSOC);
            return $data;
        }
    }

    function delete($tableName, $id){
        if(!empty($tableName) && !empty($id) && filter_var($id, FILTER_VALIDATE_INT) && $tableName == "doctors" || $tableName == "patients" || $tableName == "departements" || $tableName == "medications" || $tableName == "appointments" || $tableName == "prescription"){
            $sql = "delete from $tableName where id = :id";
            $stm = $conn->prepare($sql);
            $stm->bindParam(":id", $id);
            $stm->execute();
        } else{
            return "Invalide Input";
        }
    }

    // function add($tableName, $firstName=NULL, $lastName=NULL, $email=NULL, $phone=NULL, $date=NULL, $phone=NULL, $gender=NULL, $addr=NULL,$specialization=NULL, $dep_id=NULL, $dep_name=NULL, $location=NULL, $theDate=NULL, $theTime=NULL, $doc_id=NULL, $pat_id=NULL, $med_id=NULL, $instruction=NULL, $reason=NULL, $status=NULL){

    // }
}

$basemodel = new BaseModel();
$basemodel->showAll("patient"); 
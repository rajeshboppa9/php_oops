<?php
class demo{
    private $pwd;
    private $userId;

    public function updatepwd($userId,$pwd){
        echo "update password for user '".$userId."' and password is '".$pwd."'";
    }
    public function searchcourseName($userId){
        echo "check course name of user  '".$userId."'";
    }

}
    $obj = new demo();
    $obj->updatepwd("GGF","JFKDJFJLSFJLSKD");
    $obj->searchcourseName("GDFD");
?>
<?php
abstract class demo{
    public function method($name){
        echo "Game box: ".$name;
    }
     public function logo($logo){
        echo "Logo ".$logo;
    }
}                                                       
class demo2 extends demo{
     
}
$obj = new demo2();
$obj->method("A100");
$obj->logo("LOGO");

?>
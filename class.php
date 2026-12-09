<?php

class A{
    public function __construct(){
        echo "created constructor class A";
    }
    public function slide(){
        echo "This is a slide function";
    }
    public function __destruct(){
        echo "The object has been destructed";
    }

}
$myClassA = new A();
$myClassA->slide();

?>
<?php
ini_set('display_errors','0');

class ParentClass{

}

class ChildClass extends ParentClass{
    
}

class fruits{
    public $name;
    public function setName(){
        $this->name = "My Apple";
        echo $this->name;
    }
}
class Apple extends Fruits{

}

class Mango extends Fruits {

}


$apple = new Mango();
$apple->setName();

// $apple = new Apple();
// $apple->setName();

?>